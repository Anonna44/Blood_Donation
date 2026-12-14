<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\DonationHistory;
use App\Models\Donor;
use App\Models\RequestActivity;
use App\Models\RequestMessage;
use App\Models\User;
use App\Notifications\WorkflowNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * WorkflowService — the single source of truth for a request's life cycle.
 *
 * Every status change goes through here so that:
 *   - the audit trail (request_activities) is always written,
 *   - the right people are notified,
 *   - stock / donation history stay consistent.
 *
 * Nobody else is allowed to write `status` directly.
 */
class WorkflowService
{
    // ---------------------------------------------------------------- create

    public function createRequest(User $requester, array $data, ?Donor $targetDonor = null): BloodRequest
    {
        $request = BloodRequest::create([
            'requester_id'     => $requester->id,
            'blood_group'      => $targetDonor?->blood_group ?? $data['blood_group'],
            'units_needed'     => (int) $data['units_needed'],
            'urgency'          => $data['urgency'] ?? 'normal',
            'required_by'      => $data['required_by'] ?? null,
            'patient_name'     => $data['patient_name'] ?? null,
            'patient_age'      => $data['patient_age'] ?? null,
            'patient_gender'   => $data['patient_gender'] ?? null,
            'relation'         => $data['relation'] ?? null,
            'contact_phone'    => $data['contact_phone'] ?? $requester->phone,
            'reason'           => $data['reason'] ?? null,
            'hospital_id'      => $data['hospital_id'] ?? null,
            'hospital_name'    => $data['hospital_name'] ?? null,
            'hospital_address' => $data['hospital_address'] ?? null,
            'assigned_donor_id' => $targetDonor?->id,
            'status'           => 'pending',
        ]);

        // Human-friendly public tracking code: SMD-26-0001
        $request->update([
            'code' => 'SMD-' . $request->created_at->format('y') . '-' . str_pad((string) $request->id, 4, '0', STR_PAD_LEFT),
        ]);

        $this->log($request, $requester, 'created', 'Blood request submitted and added to the queue.');

        // No admin gate: the request is published to matching donors straight
        // away, so a donor can accept within seconds. Admins can still reject.
        $this->autoDispatch($request->fresh(), $targetDonor);

        return $request->fresh(['requester', 'assignedDonor.user', 'hospital']);
    }

    // ---------------------------------------------------------- auto publish

    /**
     * Publish a request to matching donors immediately (no manual admin step).
     * A specific donor may be pinned; otherwise every eligible donor of the
     * same blood group is notified and can accept from the donor board.
     */
    public function autoDispatch(BloodRequest $request, ?Donor $targetDonor = null): bool
    {
        if ($request->status !== 'pending') {
            return false;
        }

        $request->update([
            'status'            => 'approved',
            'approved_by'       => null,
            'responded_at'      => now(),
            'assigned_donor_id' => $targetDonor?->id ?? $request->assigned_donor_id,
        ]);

        $request->refresh();

        $this->log($request, $request->requester, 'auto_published',
            'Request published automatically to matching donors — no admin approval needed.');

        // 1) patient family
        $this->notify(
            $request->requester,
            'Request ' . $request->code . ' is live',
            'Matching donors can see it now. You will be notified the moment a donor confirms.',
            $request,
            'approved',
            'fa-circle-check'
        );

        // 2) hospital staff
        $this->notifyHospitalStaff($request,
            'Incoming blood request ' . $request->code,
            "{$request->blood_group} · {$request->units_needed} unit(s) expected at your hospital.",
            'fa-hospital'
        );

        // 3) a pinned donor gets it directly
        if ($request->assigned_donor_id && $request->assignedDonor?->user) {
            $this->notify(
                $request->assignedDonor->user,
                'A patient needs your blood group — ' . $request->code,
                "Requested directly for you: {$request->units_needed} unit(s) of {$request->blood_group} at "
                . ($request->hospital_name ?? 'a hospital') . '. Open the request to accept.',
                $request,
                'assignment',
                'fa-hand-holding-droplet'
            );
        }

        // 4) every other matching donor
        $this->notifyMatchingDonors($request);

        return true;
    }
    // --------------------------------------------------------------- approve

    public function approve(BloodRequest $request, User $admin, ?int $hospitalId = null, ?int $donorId = null): bool
    {
        if ($request->status !== 'pending') {
            return false;
        }

        $hospital = $hospitalId ? \App\Models\Hospital::find($hospitalId) : $request->hospital;

        $request->update([
            'status'            => 'approved',
            'approved_by'       => $admin->id,
            'responded_at'      => now(),
            'hospital_id'       => $hospital?->id ?? $request->hospital_id,
            'hospital_name'     => $request->hospital_name ?: $hospital?->name,
            'hospital_address'  => $request->hospital_address ?: $hospital?->fullAddress(),
            'assigned_donor_id' => $donorId ?: $request->assigned_donor_id,
        ]);

        $this->log($request, $admin, 'approved', $donorId
            ? 'Request approved and a donor was assigned directly.'
            : 'Request approved and published to matching donors.');

        // 1) patient family
        $this->notify(
            $request->requester,
            'Request ' . $request->code . ' approved',
            'We are now contacting matching donors. You will be notified as soon as a donor confirms.',
            $request,
            'approved',
            'fa-circle-check'
        );

        // 2) hospital staff (if the hospital has a staff account)
        $this->notifyHospitalStaff($request,
            'Incoming blood request ' . $request->code,
            "{$request->blood_group} · {$request->units_needed} unit(s) expected at your hospital.",
            'fa-hospital'
        );

        // 3) directly assigned donor
        if ($request->assigned_donor_id && $request->assignedDonor?->user) {
            $this->notify(
                $request->assignedDonor->user,
                'You have been matched to ' . $request->code,
                "A patient at " . ($request->hospital_name ?? 'a hospital') . " needs {$request->units_needed} unit(s) of {$request->blood_group}.",
                $request,
                'assignment',
                'fa-hand-holding-droplet'
            );
        }

        // 4) matching donors get the offer in their dashboard
        $this->notifyMatchingDonors($request);

        return true;
    }

    public function reject(BloodRequest $request, User $admin, string $reason): bool
    {
        if (!in_array($request->status, ['pending', 'approved'], true)) {
            return false;
        }

        $request->update([
            'status'           => 'rejected',
            'approved_by'      => $admin->id,
            'responded_at'     => now(),
            'rejection_reason' => $reason,
        ]);

        $this->log($request, $admin, 'rejected', 'Rejected: ' . $reason);

        $this->notify(
            $request->requester,
            'Request ' . $request->code . ' could not be approved',
            $reason,
            $request,
            'rejected',
            'fa-circle-xmark'
        );

        return true;
    }

    // ------------------------------------------------------------ donor side

    /**
     * A donor commits to a request. Returns false when the donor is already
     * committed elsewhere or the request is no longer open.
     */
    public function accept(BloodRequest $request, Donor $donor, ?string $appointmentAt = null): bool
    {
        if (!in_array($request->status, ['approved', 'pending'], true)) {
            return false;
        }

        if ($request->assigned_donor_id && $request->assigned_donor_id !== $donor->id) {
            return false;
        }

        // A donor can hold only one live commitment.
        $other = $donor->activeCommitment();
        if ($other && $other->id !== $request->id) {
            return false;
        }

        if ($request->requester_id === $donor->user_id) {
            return false;
        }

        $appointment = $appointmentAt
            ? Carbon::parse($appointmentAt)
            : now()->addDay()->setTime(10, 0);

        $request->update([
            'status'            => 'donor_accepted',
            'assigned_donor_id' => $donor->id,
            'donor_accepted_at' => now(),
            'appointment_at'    => $appointment,
            'donation_code'     => $this->uniqueDonationCode(),
        ]);

        $this->log($request, $donor->user, 'donor_accepted',
            'Donor confirmed. Appointment set for ' . $appointment->format('d M Y, g:i A') . '.');

        // Contact exchange is now allowed; record it in the thread for everyone.
        $this->systemMessage($request,
            'Contact exchange unlocked. Patient family: ' . ($request->requester->phone ?? 'phone not provided')
            . ' · Donor: ' . ($donor->user->phone ?? 'phone not provided')
            . ' · Appointment: ' . $appointment->format('d M Y, g:i A'));

        $this->notify(
            $request->requester,
            'A donor confirmed for ' . $request->code,
            ($donor->user->name) . " will donate at " . ($request->hospital?->name ?? $request->hospital_name ?? 'the hospital')
            . ' on ' . $appointment->format('d M Y, g:i A') . '. Contact details are now visible on the request page.',
            $request,
            'donor_accepted',
            'fa-hand-holding-droplet'
        );

        $this->notify(
            $donor->user,
            'Donation confirmed — ' . $request->code,
            'Please reach ' . ($request->hospital?->name ?? $request->hospital_name ?? 'the hospital')
            . ' on ' . $appointment->format('d M Y, g:i A') . '. Show your donation code at the desk.',
            $request,
            'donor_accepted',
            'fa-calendar-check'
        );

        $this->notifyHospitalStaff($request,
            'Expected donation ' . $request->code,
            ($donor->user->name) . " is expected on " . $appointment->format('d M Y, g:i A') . " for {$request->blood_group}.",
            'fa-calendar-day'
        );

        return true;
    }

    public function decline(BloodRequest $request, Donor $donor, ?string $note = null): bool
    {
        if ($request->assigned_donor_id !== $donor->id) {
            return false;
        }
        if (!in_array($request->status, ['approved', 'donor_accepted'], true)) {
            return false;
        }

        $request->update([
            'status'            => 'approved',
            'assigned_donor_id' => null,
            'donor_declined_at' => now(),
            'donor_accepted_at' => null,
            'donation_code'     => null,
            'appointment_at'    => null,
        ]);

        $this->log($request, $donor->user, 'donor_declined',
            'Donor stepped back' . ($note ? ': ' . $note : '.') . ' Request re-opened for other donors.');

        User::where('role', 'admin')->get()->each(function (User $admin) use ($request) {
            $this->notify($admin, 'Donor stepped back from ' . $request->code,
                'The request is open again. Please assign another donor.', $request, 'declined', 'fa-user-slash');
        });

        $this->notify($request->requester, 'Finding another donor for ' . $request->code,
            'Your donor could not proceed. We are contacting other matching donors now.',
            $request, 'declined', 'fa-rotate');

        return true;
    }

    // --------------------------------------------------------- hospital desk

    /**
     * Hospital staff types the donor's 6-digit code at the reception.
     * @return array{ok: bool, message: string}
     */
    public function verifyAtHospital(BloodRequest $request, User $staff, string $code): array
    {
        if ($request->status !== 'donor_accepted') {
            return ['ok' => false, 'message' => 'This request is not waiting for a donation right now.'];
        }

        if (!$request->donation_code || !hash_equals($request->donation_code, trim($code))) {
            return ['ok' => false, 'message' => 'Donation code does not match. Please re-check with the donor.'];
        }

        /*if ($staff->isHospital() && $request->hospital_id && $staff->hospital_id !== $request->hospital_id) {
            return ['ok' => false, 'message' => 'This donation belongs to another hospital.'];
        }*/

        $units = max(1, (int) $request->units_needed);

        DB::transaction(function () use ($request, $units) {
            $request->update([
                'status'              => 'donated',
                'donated_at'          => now(),
                'hospital_verified_at' => now(),
                'units_collected'     => $units,
            ]);

            if (!$request->donationHistory) {
                DonationHistory::create([
                    'donor_id'      => $request->assigned_donor_id,
                    'request_id'    => $request->id,
                    'donation_date' => now()->toDateString(),
                    'blood_group'   => $request->blood_group,
                    'units_donated' => $units,
                    'notes'         => 'Verified at ' . ($request->hospital?->name ?? $request->hospital_name ?? 'hospital'),
                ]);
            }

            if ($donor = $request->assignedDonor) {
                $donor->increment('total_donations');
                $donor->update(['last_donation_date' => now(), 'is_available' => true]);
            }

            BloodStock::forGroup($request->blood_group)?->restock($units);
        });

        $request->refresh();

        $this->log($request, $staff, 'donated',
            'Hospital verified the donation (' . $units . ' unit(s) received).');

        $this->notify($request->requester, 'Blood collected for ' . $request->code,
            'The hospital has verified the donation. Please confirm receipt to complete the request.',
            $request, 'donated', 'fa-syringe');

        if ($request->donorUser()) {
            $this->notify($request->donorUser(), 'Thank you — donation verified',
                'Your donation for ' . $request->code . ' is verified. Please confirm on the request page.',
                $request, 'donated', 'fa-heart');
        }

        return ['ok' => true, 'message' => 'Donation verified. The request is now waiting for donor and family confirmation.'];
    }

    // ----------------------------------------------------------- confirmations

    public function confirmDonor(BloodRequest $request, User $user): bool
    {
        if ($request->status !== 'donated' || $request->donor_confirmed_at) {
            return false;
        }
        if ($request->donorUser()?->id !== $user->id && !$user->isAdmin()) {
            return false;
        }

        $request->update(['donor_confirmed_at' => now()]);
        $this->log($request, $user, 'confirmed', 'Donor confirmed the donation.');
        $this->maybeComplete($request);

        return true;
    }

    public function confirmRecipient(BloodRequest $request, User $user): bool
    {
        if ($request->status !== 'donated' || $request->recipient_confirmed_at) {
            return false;
        }
        if ($request->requester_id !== $user->id && !$user->isAdmin()) {
            return false;
        }

        $request->update(['recipient_confirmed_at' => now()]);
        $this->log($request, $user, 'confirmed', 'Patient family confirmed receiving the blood.');
        $this->maybeComplete($request);

        return true;
    }

    public function maybeComplete(BloodRequest $request): bool
    {
        $request->refresh();
        if ($request->status !== 'donated') {
            return false;
        }
        if ($request->donor_confirmed_at && $request->recipient_confirmed_at && $request->hospital_verified_at) {
            $this->complete($request, null);
            return true;
        }
        return false;
    }

    /** Admin override: close the request even if one confirmation is missing. */
    public function forceComplete(BloodRequest $request, User $admin): bool
    {
        if (!in_array($request->status, ['donated', 'donor_accepted'], true)) {
            return false;
        }
        $this->complete($request, $admin);
        return true;
    }

    public function complete(BloodRequest $request, ?User $actor): void
    {
        if ($request->status === 'fulfilled') {
            return;
        }

        DB::transaction(function () use ($request) {
            $units = (int) ($request->units_collected ?: $request->units_needed);

            $request->update([
                'status'             => 'fulfilled',
                'fulfilled_at'       => now(),
                'units_collected'    => $units,
                'verification_code'  => $request->verification_code ?: $this->certificateNumber(),
                'recipient_confirmed_at' => $request->recipient_confirmed_at ?: now(),
                'donor_confirmed_at' => $request->donor_confirmed_at ?: now(),
            ]);

            // Blood is handed to the patient: take it out of the bank.
            BloodStock::forGroup($request->blood_group)?->consume($units);
        });

        $request->refresh();

        $this->log($request, $actor, 'fulfilled',
            'Request completed. Certificate ' . $request->verification_code . ' issued.');

        $this->systemMessage($request,
            'Request completed. Certificate ' . $request->verification_code . ' issued and can be verified publicly.');

        if ($request->requester) {
            $this->notify($request->requester, 'Request ' . $request->code . ' completed',
                'Thank you for using the service. Certificate ' . $request->verification_code . ' is available on the request page.',
                $request, 'fulfilled', 'fa-award');
        }

        if ($request->donorUser()) {
            $this->notify($request->donorUser(), 'You saved a life — ' . $request->code,
                'Your donation is complete. Your certificate is ready to download and share.',
                $request, 'fulfilled', 'fa-award');
        }
    }

    public function cancel(BloodRequest $request, User $actor, ?string $reason = null): bool
    {
        if (!in_array($request->status, ['pending', 'approved', 'donor_accepted'], true)) {
            return false;
        }

        $request->update([
            'status'           => 'cancelled',
            'rejection_reason' => $reason,
        ]);

        $this->log($request, $actor, 'cancelled', 'Request cancelled' . ($reason ? ': ' . $reason : '.'));

        if ($request->donorUser() && $request->donorUser()->id !== $actor->id) {
            $this->notify($request->donorUser(), 'Request ' . $request->code . ' cancelled',
                'You no longer need to attend. Thank you for standing by.', $request, 'cancelled', 'fa-ban');
        }

        return true;
    }

    // -------------------------------------------------------------- messaging

    public function postMessage(BloodRequest $request, User $user, string $body): RequestMessage
    {
        $message = RequestMessage::create([
            'blood_request_id' => $request->id,
            'user_id'          => $user->id,
            'body'             => $body,
        ]);

        // Notify every other participant.
        $recipients = collect([$request->requester, $request->donorUser()])
            ->merge(User::where('role', 'admin')->get())
            ->merge($request->hospital_id ? User::where('hospital_id', $request->hospital_id)->get() : collect())
            ->filter()
            ->unique('id')
            ->reject(fn (User $u) => $u->id === $user->id);

        foreach ($recipients as $recipient) {
            $this->notify($recipient, 'New message on ' . $request->code,
                Str::limit($body, 90), $request, 'message', 'fa-comment-dots');
        }

        return $message;
    }

    public function systemMessage(BloodRequest $request, string $body): void
    {
        RequestMessage::create([
            'blood_request_id' => $request->id,
            'user_id'          => null,
            'body'             => $body,
            'is_system'        => true,
        ]);
    }

    // ----------------------------------------------------------------- utils

    public function log(BloodRequest $request, ?User $actor, string $action, string $description): RequestActivity
    {
        return RequestActivity::create([
            'blood_request_id' => $request->id,
            'user_id'          => $actor?->id,
            'action'           => $action,
            'description'      => $description,
        ]);
    }

    public function notify(User $user, string $title, string $message, ?BloodRequest $request = null, string $type = 'info', string $icon = 'fa-bell'): void
    {
        $user->notify(new WorkflowNotification(
            $title,
            $message,
            $request?->id,
            $type,
            $icon,
            $request ? route('requests.show', $request->id) : null
        ));
    }

    private function notifyHospitalStaff(BloodRequest $request, string $title, string $message, string $icon): void
    {
        if (!$request->hospital_id) {
            return;
        }
        User::where('hospital_id', $request->hospital_id)->where('role', 'hospital')->get()
            ->each(fn (User $staff) => $this->notify($staff, $title, $message, $request, 'hospital', $icon));
    }

    /** Offer the request to eligible donors of the same blood group (max 25). */
    private function notifyMatchingDonors(BloodRequest $request): void
    {
        $requesterDonorId = Donor::where('user_id', $request->requester_id)->value('id');

        Donor::with('user')
            ->where('blood_group', $request->blood_group)
            ->where('is_available', true)
            ->when($requesterDonorId, fn ($q) => $q->where('id', '!=', $requesterDonorId))
            ->where(fn ($q) => $q->whereNull('last_donation_date')
                ->orWhere('last_donation_date', '<', now()->subDays(Donor::DONATION_COOLDOWN_DAYS)))
            ->limit(25)
            ->get()
            ->each(function (Donor $donor) use ($request) {
                if ($donor->user) {
                    $this->notify($donor->user, 'Blood needed: ' . $request->blood_group,
                        "A patient at " . ($request->hospital_name ?? 'a hospital') . " needs {$request->units_needed} unit(s). Open the request to accept.",
                        $request, 'opportunity', 'fa-hand-holding-droplet');
                }
            });
    }

    private function uniqueDonationCode(): string
    {
        do {
            $code = (string) random_int(100000, 999999);
        } while (BloodRequest::where('donation_code', $code)->whereIn('status', ['donor_accepted'])->exists());

        return $code;
    }

    private function certificateNumber(): string
    {
        do {
            $code = 'SMD-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
        } while (BloodRequest::where('verification_code', $code)->exists());

        return $code;
    }
}
