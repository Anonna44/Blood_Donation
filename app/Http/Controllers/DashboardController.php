<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\BloodRequest;
use App\Models\DonationHistory;
use App\Models\Donor;
use App\Models\Hospital;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Role-aware dashboard:
 *   admin    -> approval queue, live pipeline
 *   donor    -> matching opportunities, active commitment, eligibility
 *   recipient-> own requests + progress
 *   hospital -> redirected to the hospital portal
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isHospital()) {
            return redirect()->route('hospital.dashboard');
        }

        $alerts = Alert::where('is_active', true)->latest()->take(3)->get();

        $stats = [
            'total_donors'     => Donor::count(),
            'available_donors' => Donor::where('is_available', true)->count(),
            'hospitals'        => Hospital::where('is_active', true)->count(),
            'active_requests'  => BloodRequest::whereIn('status', BloodRequest::ACTIVE_STATUSES)->count(),
            'fulfilled'        => BloodRequest::where('status', 'fulfilled')->count(),
            'units'            => (int) BloodRequest::where('status', 'fulfilled')->sum('units_needed'),
        ];

        $recentRequests = BloodRequest::with(['hospital', 'assignedDonor.user'])
            ->latest()->take(6)->get();

        $myRequests = BloodRequest::with(['hospital', 'assignedDonor.user'])
            ->where('requester_id', $user->id)->latest()->take(6)->get();

        $myDonations = collect();
        $assignedRequests = collect();
        $opportunities = collect();
        $eligibleFrom = null;

        if ($user->isDonor() && $user->donorProfile) {
            $donor = $user->donorProfile;
            $eligibleFrom = $donor->eligibleAfter();

            $myDonations = DonationHistory::where('donor_id', $donor->id)
                ->latest('donation_date')->take(5)->get();

            $assignedRequests = BloodRequest::with(['requester', 'hospital'])
                ->where('assigned_donor_id', $donor->id)
                ->whereIn('status', ['donor_accepted', 'donated'])
                ->latest()->get();

            $opportunities = BloodRequest::with(['requester', 'hospital'])
                ->where('blood_group', $donor->blood_group)
                ->whereIn('status', ['pending', 'approved'])
                ->where('requester_id', '!=', $user->id)
                ->latest()->take(4)->get();
        }

        // Admin pipeline counters
        $pipeline = [];
        if ($user->isAdmin()) {
            $pipeline = BloodRequest::selectRaw('status, count(*) as total')
                ->groupBy('status')->pluck('total', 'status')->all();
        }

        $pendingApprovals = $user->isAdmin()
            ? BloodRequest::with(['requester', 'hospital'])->where('status', 'pending')->latest()->take(5)->get()
            : collect();

        $awaitingConfirm = $user->isAdmin()
            ? BloodRequest::with(['requester', 'assignedDonor.user'])->where('status', 'donated')->latest()->take(5)->get()
            : collect();

        return view('dashboard', compact(
            'user', 'alerts', 'stats', 'recentRequests', 'myRequests', 'myDonations',
            'assignedRequests', 'opportunities', 'eligibleFrom', 'pipeline',
            'pendingApprovals', 'awaitingConfirm'
        ));
    }
}
