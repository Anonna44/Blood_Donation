<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * BloodRequest — the heart of the system.
 *
 * Status machine (see App\Services\WorkflowService):
 *   pending  -> approved -> donor_accepted -> donated -> fulfilled
 *   any of the first three -> cancelled
 *   pending/approved -> rejected
 */
class BloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'requester_id', 'blood_group', 'units_needed', 'urgency', 'required_by',
        'patient_name', 'patient_age', 'patient_gender', 'relation', 'reason', 'contact_phone',
        'hospital_name', 'hospital_address', 'hospital_id',
        'status', 'approved_by', 'assigned_donor_id', 'responded_at', 'fulfilled_at',
        'donation_code', 'verification_code', 'appointment_at',
        'donor_accepted_at', 'donor_declined_at', 'donated_at', 'hospital_verified_at',
        'donor_confirmed_at', 'recipient_confirmed_at',
        'rejection_reason', 'admin_notes', 'units_collected',
    ];

    protected $casts = [
        'required_by'           => 'date',
        'appointment_at'        => 'datetime',
        'responded_at'          => 'datetime',
        'fulfilled_at'          => 'datetime',
        'donor_accepted_at'     => 'datetime',
        'donor_declined_at'     => 'datetime',
        'donated_at'            => 'datetime',
        'hospital_verified_at'  => 'datetime',
        'donor_confirmed_at'    => 'datetime',
        'recipient_confirmed_at' => 'datetime',
        'units_collected'       => 'integer',
        'units_needed'          => 'integer',
    ];

    public const ACTIVE_STATUSES = ['pending', 'approved', 'donor_accepted', 'donated'];

    // ---------------------------------------------------------------- labels

    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending'        => 'Received',
            'approved'       => 'Live — Finding Donor',
            'donor_accepted' => 'Donor Confirmed',
            'donated'        => 'Donated — Awaiting Confirmation',
            'fulfilled'      => 'Completed',
            'rejected'       => 'Rejected',
            'cancelled'      => 'Cancelled',
            default          => 'Unknown',
        };
    }

    public function statusLabel(): string
    {
        return static::getStatusLabel($this->status);
    }

    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'pending'        => 'warning',
            'approved'       => 'info',
            'donor_accepted' => 'primary',
            'donated'        => 'purple',
            'fulfilled'      => 'success',
            'rejected'       => 'danger',
            'cancelled'      => 'secondary',
            default          => 'secondary',
        };
    }

    public function statusColor(): string
    {
        return static::getStatusColor($this->status);
    }

    public function statusIcon(): string
    {
        return match ($this->status) {
            'pending'        => 'fa-inbox',
            'approved'       => 'fa-magnifying-glass',
            'donor_accepted' => 'fa-hand-holding-droplet',
            'donated'        => 'fa-syringe',
            'fulfilled'      => 'fa-circle-check',
            'rejected'       => 'fa-circle-xmark',
            'cancelled'      => 'fa-ban',
            default          => 'fa-circle-info',
        };
    }

    public function urgencyLabel(): string
    {
        return match ($this->urgency ?? 'normal') {
            'critical' => 'Critical',
            'urgent'   => 'Urgent',
            default    => 'Normal',
        };
    }

    public function urgencyColor(): string
    {
        return match ($this->urgency ?? 'normal') {
            'critical' => 'danger',
            'urgent'   => 'warning',
            default    => 'secondary',
        };
    }

    // ------------------------------------------------------------ relations

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function assignedDonor()
    {
        return $this->belongsTo(Donor::class, 'assigned_donor_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function donationHistory()
    {
        // donation_history uses request_id as its foreign key.
        return $this->hasOne(DonationHistory::class, 'request_id');
    }

    public function activities()
    {
        return $this->hasMany(RequestActivity::class)->latest();
    }

    public function messages()
    {
        return $this->hasMany(RequestMessage::class)->oldest();
    }

    // ------------------------------------------------------------- helpers

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function isParticipant(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->isAdmin() || $user->id === $this->requester_id) {
            return true;
        }
        if ($this->assignedDonor && $this->assignedDonor->user_id === $user->id) {
            return true;
        }
        return $user->isHospital() && $this->hospital_id && $user->hospital_id === $this->hospital_id;
    }

    /**
     * Contact details (phone) are private: revealed only to participants once
     * a donor has committed, so nobody can harvest phone numbers from the app.
     */
    public function canSeeContacts(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        if (!$this->isParticipant($user)) {
            return false;
        }
        return in_array($this->status, ['donor_accepted', 'donated', 'fulfilled'], true);
    }

    /** Donor-facing progress bar: 5 milestones. */
    public function progressSteps(): array
    {
        $steps = [
            ['key' => 'submitted', 'label' => 'Request received', 'icon' => 'fa-paper-plane', 'at' => $this->created_at],
            ['key' => 'approved',  'label' => $this->approved_by ? 'Admin approved' : 'Published to donors',
             'icon' => 'fa-shield-heart', 'at' => $this->responded_at],
            ['key' => 'donor',     'label' => 'Donor confirmed',  'icon' => 'fa-hand-holding-droplet', 'at' => $this->donor_accepted_at],
            ['key' => 'donated',   'label' => 'Donation verified', 'icon' => 'fa-syringe', 'at' => $this->hospital_verified_at ?? $this->donated_at],
            ['key' => 'completed', 'label' => 'Completed',        'icon' => 'fa-award', 'at' => $this->fulfilled_at],
        ];

        $currentAssigned = false;
        foreach ($steps as &$step) {
            if ($step['at']) {
                $step['state'] = 'done';
            } elseif (in_array($this->status, ['rejected', 'cancelled'], true)) {
                $step['state'] = 'skipped';
            } elseif (!$currentAssigned) {
                $step['state'] = 'current';
                $currentAssigned = true;
            } else {
                $step['state'] = 'pending';
            }
        }
        return $steps;
    }

    /** Which confirmations are still missing before the request can complete. */
    public function pendingConfirmations(): array
    {
        $needed = [];
        if (!$this->hospital_verified_at) {
            $needed[] = 'Hospital verification';
        }
        if (!$this->donor_confirmed_at) {
            $needed[] = 'Donor confirmation';
        }
        if (!$this->recipient_confirmed_at) {
            $needed[] = 'Patient family confirmation';
        }
        return $needed;
    }

    public function donorUser(): ?User
    {
        return $this->assignedDonor?->user;
    }
}
