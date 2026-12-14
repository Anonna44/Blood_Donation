<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Donor;
use App\Models\DonationHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_donors' => Donor::count(),
            'available_donors' => Donor::where('is_available', true)->count(),
            'unavailable_donors' => Donor::where('is_available', false)->count(),
            'pending_requests' => BloodRequest::where('status', 'pending')->count(),
            'approved_requests' => BloodRequest::where('status', 'approved')->count(),
            'fulfilled_requests' => BloodRequest::where('status', 'fulfilled')->count(),
            'rejected_requests' => BloodRequest::where('status', 'rejected')->count(),
            'total_blood_collected' => BloodRequest::where('status', 'fulfilled')->sum('units_needed'),
            'donated_requests' => BloodRequest::where('status', 'donated')->count(),
            'active_requests' => BloodRequest::whereIn('status', BloodRequest::ACTIVE_STATUSES)->count(),
            'total_hospitals' => \App\Models\Hospital::count(),
            'active_hospitals' => \App\Models\Hospital::where('is_active', true)->count(),
            'blood_by_group' => $this->getBloodGroupStats(),
        ];

        $recentActivity = [];
        $recentActivity['donors'] = Donor::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentActivity['requests'] = BloodRequest::with(['requester', 'assignedDonor.user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $recentActivity['alerts'] = Alert::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentActivity'));
    }

    public function donors()
    {
        $donors = Donor::with(['user', 'donations'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $bloodGroupStats = Donor::selectRaw('blood_group, count(*) as count')
            ->groupBy('blood_group')
            ->orderBy('count', 'desc')
            ->get();

        return view('admin.donors', compact('donors', 'bloodGroupStats'));
    }

    public function requests()
    {
        $requests = BloodRequest::with(['requester', 'assignedDonor.user', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $counts = BloodRequest::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Always show every status so the overview keeps a stable 4-card layout
        $statusStats = collect(['pending', 'approved', 'fulfilled', 'rejected'])
            ->map(fn ($status) => (object) [
                'status' => $status,
                'count' => $counts[$status] ?? 0,
            ]);

        return view('admin.requests', compact('requests', 'statusStats'));
    }

    public function stats()
    {
        $bloodGroupStats = Donor::selectRaw('blood_group, count(*) as donor_count')
            ->groupBy('blood_group')
            ->orderBy('donor_count', 'desc')
            ->get();

        $requestStats = BloodRequest::selectRaw('
            blood_group,
            count(*) as request_count,
            sum(units_needed) as total_units
        ')
            ->groupBy('blood_group')
            ->get();

        $dailyDonations = DonationHistory::selectRaw('
            DATE(donation_date) as date,
            count(*) as donations,
            sum(units_donated) as units
        ')
            ->where('donation_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topDonors = Donor::with('user')
            ->withCount('donations')
            ->orderBy('donations_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.stats', compact(
            'bloodGroupStats',
            'requestStats',
            'dailyDonations',
            'topDonors'
        ));
    }

    public function destroyDonor($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->delete();
        return back()->with('success', 'Donor record deleted.');
    }

    public function destroyRequest($id)
    {
        $request = BloodRequest::findOrFail($id);
        $request->delete();
        return back()->with('success', 'Request deleted.');
    }

    public function broadcastAlert(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
            'type' => 'required|in:emergency,broadcast,info',
            'expires_at' => 'nullable|date|after:now',
        ]);

        Alert::create([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'expires_at' => $request->expires_at,
        ]);

        return back()->with('success', 'Alert broadcast successfully!');
    }

    /**
     * Blood bank inventory management (admin).
     */
    public function stocks()
    {
        // Ensure a row exists for every blood group
        foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $g) {
            BloodStock::firstOrCreate(['blood_group' => $g], ['units_available' => 0, 'min_threshold' => 5]);
        }
        $stocks = BloodStock::orderBy('blood_group')->get();
        return view('admin.stocks', compact('stocks'));
    }

    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'units_available' => 'required|integer|min:0|max:100000',
            'min_threshold'   => 'required|integer|min:0|max:1000',
        ]);
        $stock = BloodStock::findOrFail($id);
        $stock->update($request->only('units_available', 'min_threshold'));
        return back()->with('success', "Stock updated for {$stock->blood_group}.");
    }

    /**
     * Export donors as CSV.
     */
    public function exportDonors()
    {
        $donors = Donor::with('user')->get();
        $rows = [];
        $rows[] = ['ID', 'Name', 'Email', 'Blood Group', 'City', 'Available', 'Eligible', 'Total Donations', 'Last Donation'];
        foreach ($donors as $d) {
            $rows[] = [
                $d->id,
                $d->user?->name,
                $d->user?->email,
                $d->blood_group,
                $d->city,
                $d->is_available ? 'Yes' : 'No',
                $d->isEligible() ? 'Yes' : 'No',
                $d->total_donations,
                $d->last_donation_date?->format('Y-m-d'),
            ];
        }
        return $this->csvResponse('donors_export.csv', $rows);
    }

    /**
     * Export blood requests as CSV.
     */
    public function exportRequests()
    {
        $requests = BloodRequest::with(['requester', 'assignedDonor.user'])->get();
        $rows = [];
        $rows[] = ['Code', 'ID', 'Blood Group', 'Urgency', 'Units', 'Status', 'Requester', 'Assigned Donor', 'Hospital', 'Certificate', 'Created'];
        foreach ($requests as $r) {
            $rows[] = [
                $r->code,
                $r->id,
                $r->blood_group,
                $r->urgency,
                $r->units_needed,
                $r->status,
                $r->requester?->name,
                $r->assignedDonor?->user?->name,
                $r->hospital_name,
                $r->verification_code,
                $r->created_at?->format('Y-m-d H:i'),
            ];
        }
        return $this->csvResponse('requests_export.csv', $rows);
    }

    private function csvResponse(string $filename, array $rows)
    {
        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        };
        return Response::stream($callback, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Hospital network management.
     */
    public function hospitals()
    {
        $hospitals = \App\Models\Hospital::withCount('requests')
            ->orderBy('division')->orderBy('name')->paginate(25);

        $byDivision = \App\Models\Hospital::selectRaw('division, count(*) as total')
            ->groupBy('division')->pluck('total', 'division');

        return view('admin.hospitals', compact('hospitals', 'byDivision'));
    }

    public function storeHospital(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'division'    => 'required|in:' . implode(',', \App\Models\Hospital::DIVISIONS),
            'district'    => 'required|string|max:100',
            'address'     => 'nullable|string|max:300',
            'phone'       => 'nullable|string|max:40',
            'email'       => 'nullable|email|max:150',
            'type'        => 'required|in:government,private,trust',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'beds'        => 'nullable|integer|min:0|max:10000',
            'has_blood_bank' => 'nullable|boolean',
            'is_24_7'     => 'nullable|boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        $data['has_blood_bank'] = $request->boolean('has_blood_bank');
        $data['is_24_7']        = $request->boolean('is_24_7');

        \App\Models\Hospital::create($data);

        return back()->with('success', 'Hospital added to the network.');
    }

    public function toggleHospital($id)
    {
        $hospital = \App\Models\Hospital::findOrFail($id);
        $hospital->update(['is_active' => !$hospital->is_active]);

        return back()->with('success', $hospital->name . ' is now ' . ($hospital->is_active ? 'active' : 'inactive') . '.');
    }

    /**
     * Count donors per blood group in a single query (avoids 8 separate queries).
     * Groups with zero donors are still included so the chart keeps 8 bars.
     */
    private function getBloodGroupStats(): array
    {
        $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $stats  = array_fill_keys($groups, 0);

        $rows = Donor::selectRaw('blood_group, count(*) as total')
            ->groupBy('blood_group')
            ->pluck('total', 'blood_group');

        foreach ($rows as $group => $total) {
            if (array_key_exists($group, $stats)) {
                $stats[$group] = (int) $total;
            }
        }

        return $stats;
    }
}
