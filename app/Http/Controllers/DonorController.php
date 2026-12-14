<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\User;
use App\Models\DonationHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * DonorController
 *
 * Handles everything about blood donors:
 *   - listing / searching donors
 *   - creating, editing, deleting a donor profile (one profile per user)
 *   - showing a single donor's profile
 *   - toggling "available for donation" status
 */
class DonorController extends Controller
{
    /**
     * List all donors (paginated), newest first.
     */
    public function index()
    {
        $donors = Donor::with('user')        // eager-load user to avoid N+1 queries
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalDonors     = Donor::count();
        $availableDonors = Donor::where('is_available', true)->count();

        return view('donors.index', compact('donors', 'totalDonors', 'availableDonors'));
    }

    /**
     * Search donors by blood group (+ optional city / GPS radius).
     */
    public function search(Request $request)
    {
        $request->validate([
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'city'        => 'nullable|string|max:100',
            'lat'         => 'nullable|numeric',
            'lng'         => 'nullable|numeric',
            'radius'      => 'nullable|integer|min:1|max:200',
        ]);

        $bloodGroup = $request->blood_group;
        $city       = $request->city;
        $lat        = $request->filled('lat') ? (float) $request->lat : null;
        $lng        = $request->filled('lng') ? (float) $request->lng : null;
        $radius     = $request->radius ?? 50;

        $query = Donor::with('user')
            ->where('blood_group', $bloodGroup)
            ->where('is_available', true);

        if ($city) {
            $query->where('city', 'like', "%{$city}%");
        }

        $donors = $query->get();

        // Optional GPS filter: keep only donors within $radius km, sorted by distance
        if ($lat !== null && $lng !== null) {
            $donors = $donors
                ->map(function ($donor) use ($lat, $lng) {
                    // Compute distance once and store it on the model for sorting
                    $donor->distance = (!empty($donor->latitude) && !empty($donor->longitude))
                        ? $this->calculateDistance($donor->latitude, $donor->longitude, $lat, $lng)
                        : null;
                    return $donor;
                })
                ->filter(fn ($donor) => $donor->distance !== null && $donor->distance <= $radius)
                ->sortBy('distance')
                ->values();
        }

        return view('donors.search', compact('donors', 'bloodGroup', 'city', 'lat', 'lng', 'radius'));
    }

    /**
     * Show the "create / edit donor profile" form.
     * One form serves both modes: edit mode when the user already has a profile.
     */
    public function create()
    {
        $user            = Auth::user();
        $bloodGroups     = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $myDonorProfile  = $user->donorProfile;   // null if the user has no profile yet

        return view('donors.create', compact('bloodGroups', 'myDonorProfile'));
    }

    /**
     * Store a brand-new donor profile.
     * Guard: a user may own only ONE donor profile.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Guard: prevent a second profile for the same user
        if (Donor::where('user_id', $user->id)->exists()) {
            return back()->withErrors(['error' => 'You already have a donor profile.']);
        }

        $request->validate([
            'blood_group'          => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'              => 'nullable|string|max:500',
            'city'                 => 'nullable|string|max:100',
            'state'                => 'nullable|string|max:100',
            'latitude'             => 'nullable|numeric',
            'longitude'            => 'nullable|numeric',
            'hospital_affiliation' => 'nullable|string|max:200',
            'medical_notes'        => 'nullable|string|max:1000',
            'is_available'         => 'boolean',
        ]);

        Donor::create([
            'user_id'              => $user->id,
            'blood_group'          => $request->blood_group,
            'address'              => $request->address,
            'city'                 => $request->city,
            'state'                => $request->state,
            'latitude'             => $request->latitude,
            'longitude'            => $request->longitude,
            'hospital_affiliation' => $request->hospital_affiliation,
            'medical_notes'        => $request->medical_notes,
            // boolean() returns false when the checkbox is unchecked (not sent)
            'is_available'         => $request->boolean('is_available'),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Donor profile created successfully!');
    }

    /**
     * Show a single donor's profile + nearby donors of the same blood group.
     */
    public function show($id)
    {
        $donor = Donor::with(['user', 'donations', 'assignedRequests'])
            ->findOrFail($id);

        // Other available donors with the same blood group (for "request blood" fallback)
        $nearbyDonors = Donor::with('user')
            ->where('blood_group', $donor->blood_group)
            ->where('is_available', true)
            ->where('id', '!=', $donor->id)
            ->take(5)
            ->get();

        return view('donors.show', compact('donor', 'nearbyDonors'));
    }

    /**
     * Update an existing donor profile.
     * Allowed for the profile owner or an admin.
     */
    public function update(Request $request, $id)
    {
        $donor = Donor::findOrFail($id);
        $user  = Auth::user();

        if ($donor->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'blood_group'          => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'              => 'nullable|string|max:500',
            'city'                 => 'nullable|string|max:100',
            'state'                => 'nullable|string|max:100',
            'latitude'             => 'nullable|numeric',
            'longitude'            => 'nullable|numeric',
            'hospital_affiliation' => 'nullable|string|max:200',
            'medical_notes'        => 'nullable|string|max:1000',
            'is_available'         => 'boolean',
        ]);

        $donor->update([
            'blood_group'          => $request->blood_group,
            'address'              => $request->address,
            'city'                 => $request->city,
            'state'                => $request->state,
            'latitude'             => $request->latitude,
            'longitude'            => $request->longitude,
            'hospital_affiliation' => $request->hospital_affiliation,
            'medical_notes'        => $request->medical_notes,
            'is_available'         => $request->boolean('is_available'),
        ]);

        return redirect()->route('donors.show', $donor->id)
            ->with('success', 'Donor profile updated successfully!');
    }

    /**
     * Delete a donor profile.
     */
    public function destroy($id)
    {
        $donor = Donor::findOrFail($id);
        $user  = Auth::user();

        if ($donor->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $donor->delete();
        return back()->with('success', 'Donor profile deleted successfully!');
    }

    /**
     * Toggle "available for donation" on/off.
     * Can be done by the donor themselves OR an admin (emergency override).
     */
    public function toggleAvailability($id)
    {
        $donor = Donor::findOrFail($id);
        $user  = Auth::user();

        if ($donor->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $donor->is_available = !$donor->is_available;
        $donor->save();

        $status  = $donor->is_available ? 'available' : 'unavailable';
        $message = $donor->user_id === $user->id
            ? "You are now {$status} for donation."
            : ($donor->user?->name ?? 'Donor') . " is now {$status} for donation.";

        return back()->with('success', $message);
    }

    /**
     * All available donors shown on a map (Leaflet).
     */
    public function mapView()
    {
        $donors = Donor::where('is_available', true)
            ->with('user')
            ->get();

        return view('donors.map', compact('donors'));
    }

    /**
     * Donation history of the logged-in donor.
     */
    public function myDonations()
    {
        $user = Auth::user();

        $donations = DonationHistory::whereHas('donor', fn ($q) => $q->where('user_id', $user->id))
            ->with('request')
            ->orderBy('donation_date', 'desc')
            ->paginate(20);

        return view('donors.mydonations', compact('donations'));
    }

    /**
     * Haversine formula: distance (km) between two GPS points.
     */
    private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $lat1 = deg2rad($lat1);
        $lng1 = deg2rad($lng1);
        $lat2 = deg2rad($lat2);
        $lng2 = deg2rad($lng2);

        $dlat = $lat2 - $lat1;
        $dlng = $lng2 - $lng1;

        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlng / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return 6371 * $c;   // Earth radius in km
    }
}
