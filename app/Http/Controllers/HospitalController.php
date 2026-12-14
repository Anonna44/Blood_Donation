<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Hospital portal: today's appointments, desk verification, own statistics.
 */
class HospitalController extends Controller
{
    public function __construct(protected WorkflowService $workflow) {}

    public function dashboard()
    {
        $user     = Auth::user();
        $hospital = $user->hospital;

        $base = BloodRequest::where('hospital_id', $hospital->id);

        $stats = [
            'today'      => (clone $base)->where('status', 'donor_accepted')
                                ->whereDate('appointment_at', now()->toDateString())->count(),
            'waiting'    => (clone $base)->where('status', 'donor_accepted')->count(),
            'verified'   => (clone $base)->whereDate('hospital_verified_at', now()->toDateString())->count(),
            'completed'  => (clone $base)->where('status', 'fulfilled')->count(),
            'active'     => (clone $base)->whereIn('status', BloodRequest::ACTIVE_STATUSES)->count(),
        ];

        $appointments = BloodRequest::with(['requester', 'assignedDonor.user'])
            ->where('hospital_id', $hospital->id)
            ->whereIn('status', ['donor_accepted', 'donated'])
            ->orderBy('appointment_at')
            ->take(15)
            ->get();

        $recent = BloodRequest::with(['requester', 'assignedDonor.user'])
            ->where('hospital_id', $hospital->id)
            ->whereNotNull('hospital_verified_at')
            ->latest('hospital_verified_at')
            ->take(8)
            ->get();

        $donorsHere = Donor::where('hospital_affiliation', 'like', '%' . $hospital->name . '%')->count();

        return view('hospital.dashboard', compact('hospital', 'stats', 'appointments', 'recent', 'donorsHere'));
    }

    public function requests()
    {
        $hospital = Auth::user()->hospital;

        $requests = BloodRequest::with(['requester', 'assignedDonor.user'])
            ->where('hospital_id', $hospital->id)
            ->latest()
            ->paginate(20);

        return view('hospital.requests', compact('hospital', 'requests'));
    }

    /** Verify a donation with the donor's 6-digit code. */
    public function verify(Request $http)
    {
        $data = $http->validate(['donation_code' => 'required|digits:6']);

        $request = BloodRequest::where('donation_code', $data['donation_code'])
            ->whereIn('status', ['donor_accepted'])
            ->first();

        if (!$request) {
            return back()->with('error', 'No pending donation found for that code. Ask the donor to check their dashboard.');
        }

        $result = $this->workflow->verifyAtHospital($request, Auth::user(), $data['donation_code']);

        return redirect()->route('requests.show', $request->id)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
