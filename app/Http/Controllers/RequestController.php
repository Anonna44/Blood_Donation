<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Hospital;
use App\Services\MatchingService;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * RequestController — HTTP layer only.
 * All status rules live in App\Services\WorkflowService.
 */
class RequestController extends Controller
{
    public function __construct(
        protected WorkflowService $workflow,
        protected MatchingService $matcher,
    ) {}

    /** Role-scoped list: admin = everything, hospital = its own, others = their requests. */
    public function index()
    {
        $user  = Auth::user();
        $query = BloodRequest::with(['requester', 'assignedDonor.user', 'hospital'])
            ->when($user->isHospital(), fn ($q) => $q->where('hospital_id', $user->hospital_id))
            ->when(!$user->isAdmin() && !$user->isHospital(), fn ($q) => $q->where('requester_id', $user->id));

        $requests = $query->latest()->paginate(15);

        $counts = (clone $query)->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('requests.index', compact('requests', 'user', 'counts'));
    }

    /** Donor board: open requests that match my blood group. */
    public function opportunities()
    {
        $user  = Auth::user();
        $donor = $user->donorProfile;

        abort_unless($donor, 403);

        $requests = BloodRequest::with(['requester', 'hospital'])
            ->where('blood_group', $donor->blood_group)
            ->whereIn('status', ['pending', 'approved'])
            ->where('requester_id', '!=', $user->id)
            ->latest()
            ->paginate(12);

        $myActive = BloodRequest::with(['requester', 'hospital'])
            ->where('assigned_donor_id', $donor->id)
            ->whereIn('status', ['donor_accepted', 'donated'])
            ->latest()
            ->get();

        return view('requests.opportunities', compact('donor', 'requests', 'myActive'));
    }

    public function myRequests()
    {
        $requests = BloodRequest::with(['assignedDonor.user', 'hospital', 'approvedBy'])
            ->where('requester_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('requests.mine', compact('requests'));
    }

    public function create(Request $request)
    {
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        $prefillBloodGroup = $request->query('blood_group');
        if (!in_array($prefillBloodGroup, $bloodGroups, true)) {
            $prefillBloodGroup = null;
        }

        $targetDonor = $request->filled('donor_id')
            ? Donor::with('user')->find($request->integer('donor_id'))
            : null;

        $hospitals = Hospital::where('is_active', true)->orderBy('division')->orderBy('name')->get();

        return view('requests.create', compact('bloodGroups', 'prefillBloodGroup', 'targetDonor', 'hospitals'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'blood_group'      => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'units_needed'     => 'required|integer|min:1|max:20',
            'urgency'          => 'nullable|in:normal,urgent,critical',
            'required_by'      => 'nullable|date|after_or_equal:today',
            'patient_name'     => 'nullable|string|max:200',
            'patient_age'      => 'nullable|integer|min:0|max:130',
            'patient_gender'   => 'nullable|in:male,female,other',
            'relation'         => 'nullable|string|max:60',
            'reason'           => 'nullable|string|max:1000',
            'contact_phone'    => 'nullable|string|max:30',
            'hospital_id'      => 'nullable|exists:hospitals,id',
            'hospital_name'    => 'nullable|string|max:200',
            'hospital_address' => 'nullable|string|max:500',
            'donor_id'         => 'nullable|integer|exists:donors,id',
        ]);

        // A request raised from a donor profile is pinned to that donor.
        $targetDonor = null;
        if ($request->filled('donor_id')) {
            $candidate = Donor::with('user')->find($request->integer('donor_id'));
            if ($candidate && $candidate->user_id !== $user->id) {
                $targetDonor = $candidate;
            }
        }

        // Hospital selection also fills the display fields.
        if (!empty($data['hospital_id'])) {
            $hospital = Hospital::find($data['hospital_id']);
            $data['hospital_name']    = ($data['hospital_name'] ?? null) ?: $hospital->name;
            $data['hospital_address'] = ($data['hospital_address'] ?? null) ?: $hospital->fullAddress();
        }

        $bloodRequest = $this->workflow->createRequest($user, $data, $targetDonor);

        return redirect()->route('requests.show', $bloodRequest->id)
            ->with('success', 'Request submitted. Your tracking code is ' . $bloodRequest->code . ' — matching donors can see it right now, no admin approval needed.');
    }

    public function show($id)
    {
        $request = BloodRequest::with([
            'requester', 'approvedBy', 'assignedDonor.user', 'hospital',
            'activities.user', 'messages.user.hospital', 'donationHistory',
        ])->findOrFail($id);

        $viewer = Auth::user();

        // Any signed-in user may see the request, but contacts + thread are members-only.
        $isParticipant = $request->isParticipant($viewer);

        $availableDonors = collect();
        $smartCandidates = collect();

        if ($viewer->isAdmin() && $request->isActive()) {
            $availableDonors = Donor::where('blood_group', $request->blood_group)
                ->where('is_available', true)
                ->where('id', '!=', $request->assigned_donor_id ?? 0)
                ->with('user')
                ->get();

            $smartCandidates = $this->matcher->candidates($request)->take(6);
        }

        $hospitals = $viewer->isAdmin()
            ? Hospital::where('is_active', true)->orderBy('name')->get()
            : collect();

        $myDonor = $viewer->donorProfile;

        return view('requests.show', compact(
            'request', 'viewer', 'isParticipant', 'availableDonors',
            'smartCandidates', 'hospitals', 'myDonor'
        ));
    }

    // ------------------------------------------------------------- admin ops

    public function approve(Request $http, $id)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $http->validate([
            'hospital_id' => 'nullable|exists:hospitals,id',
            'donor_id'    => 'nullable|exists:donors,id',
        ]);

        $request = BloodRequest::findOrFail($id);

        $ok = $this->workflow->approve(
            $request,
            Auth::user(),
            $data['hospital_id'] ?? null,
            $data['donor_id'] ?? null
        );

        return $ok
            ? back()->with('success', 'Request approved. Matching donors have been notified.')
            : back()->with('error', 'This request is no longer waiting for approval.');
    }

    public function reject(Request $http, $id)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $http->validate(['rejection_reason' => 'required|string|max:500']);

        $ok = $this->workflow->reject(BloodRequest::findOrFail($id), Auth::user(), $data['rejection_reason']);

        return $ok
            ? back()->with('success', 'Request rejected and the family has been informed.')
            : back()->with('error', 'This request cannot be rejected at this stage.');
    }

    public function complete($id)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $ok = $this->workflow->forceComplete(BloodRequest::findOrFail($id), Auth::user());

        return $ok
            ? back()->with('success', 'Request closed and certificate issued.')
            : back()->with('error', 'Only a donated or donor-confirmed request can be closed.');
    }

    // ------------------------------------------------------------- donor ops

    public function claim(Request $http, $id)
    {
        $donor = Auth::user()->donorProfile;

        if (!$donor) {
            return redirect()->route('donors.create')
                ->with('error', 'Create your donor profile first so hospitals can verify you.');
        }

        $data = $http->validate([
            'appointment_at' => 'nullable|date|after:now',
        ]);

        $request = BloodRequest::findOrFail($id);

        if ($request->blood_group !== $donor->blood_group) {
            return back()->with('error', 'Your blood group does not match this request.');
        }

        if (!$donor->isEligible()) {
            $wait = $donor->eligibleAfter();
            return back()->with('error', 'You are not eligible to donate yet. '
                . ($wait ? 'Eligible from ' . $wait->format('d M Y') . '.' : 'Please update your availability status.'));
        }

        $ok = $this->workflow->accept($request, $donor, $data['appointment_at'] ?? null);

        if ($ok) {
            return redirect()->route('requests.show', $request->id)
                ->with('success', 'Thank you! Your donation is confirmed. Show your donation code at the hospital desk.');
        }

        // Say exactly which commitment is blocking, so the donor can clear it.
        $active = $donor->activeCommitment();

        if ($active && $active->id !== $request->id) {
            return back()->with('error', 'You already have an active donation (' . $active->code . '). '
                . 'Finish that donation, or press "I cannot make it" on your donor board to step back, '
                . 'and then accept this request.');
        }

        return back()->with('error', 'This request was just taken by another donor.');
    }

    public function decline(Request $http, $id)
    {
        $donor = Auth::user()->donorProfile;
        abort_unless($donor, 403);

        $note = $http->validate(['note' => 'nullable|string|max:300'])['note'] ?? null;

        $ok = $this->workflow->decline(BloodRequest::findOrFail($id), $donor, $note);

        return $ok
            ? back()->with('success', 'You have stepped back. The request is open for other donors.')
            : back()->with('error', 'This request is not assigned to you.');
    }

    // ---------------------------------------------------------- hospital ops

    public function verify(Request $http, $id)
    {
        $user = Auth::user();
        abort_unless($user->isHospital() || $user->isAdmin(), 403);

        $data = $http->validate(['donation_code' => 'required|digits:6']);

        $result = $this->workflow->verifyAtHospital(
            BloodRequest::findOrFail($id),
            $user,
            $data['donation_code']
        );

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    // -------------------------------------------------------- confirmations

    public function confirmDonor($id)
    {
        $ok = $this->workflow->confirmDonor(BloodRequest::findOrFail($id), Auth::user());

        return $ok
            ? back()->with('success', 'Thank you for confirming your donation.')
            : back()->with('error', 'This donation cannot be confirmed right now.');
    }

    public function confirmRecipient($id)
    {
        $request = BloodRequest::findOrFail($id);
        $ok      = $this->workflow->confirmRecipient($request, Auth::user());

        return $ok
            ? back()->with('success', 'Receipt confirmed. ' . ($request->fresh()->status === 'fulfilled'
                ? 'The request is complete — your certificate is ready.'
                : 'Waiting for the donor to confirm.'))
            : back()->with('error', 'This request cannot be confirmed right now.');
    }

    public function cancel(Request $http, $id)
    {
        $request = BloodRequest::findOrFail($id);
        $user    = Auth::user();

        abort_unless($request->requester_id === $user->id || $user->isAdmin(), 403);

        $reason = $http->validate(['reason' => 'nullable|string|max:300'])['reason'] ?? null;

        $ok = $this->workflow->cancel($request, $user, $reason);

        return $ok
            ? back()->with('success', 'Request cancelled.')
            : back()->with('error', 'A completed request cannot be cancelled.');
    }

    // -------------------------------------------------------------- messages

    public function message(Request $http, $id)
    {
        $request = BloodRequest::findOrFail($id);

        abort_unless($request->isParticipant(Auth::user()), 403, 'Only request members can post here.');

        $data = $http->validate(['body' => 'required|string|min:2|max:1000']);

        $this->workflow->postMessage($request, Auth::user(), $data['body']);

        return back()->with('success', 'Message sent.');
    }

    // ------------------------------------------------------------ certificate

    public function certificate($id)
    {
        $request = BloodRequest::with(['requester', 'assignedDonor.user', 'hospital'])->findOrFail($id);

        abort_unless($request->isParticipant(Auth::user()), 403);
        abort_unless($request->status === 'fulfilled', 404);

        return view('requests.certificate', compact('request'));
    }
}
