<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

/**
 * Public hospital directory + the Bangladesh network map.
 */
class HospitalDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $division = $request->query('division');
        $q        = $request->query('q');
        $type     = $request->query('type');

        $hospitals = Hospital::where('is_active', true)
            ->when($division, fn ($query) => $query->where('division', $division))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($q, fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('district', 'like', "%{$q}%");
            }))
            ->orderBy('division')->orderBy('name')
            ->paginate(12)->withQueryString();

        $byDivision = Hospital::where('is_active', true)
            ->selectRaw('division, count(*) as total')
            ->groupBy('division')->pluck('total', 'division');

        return view('hospitals.index', compact('hospitals', 'byDivision', 'division', 'q', 'type'));
    }

    public function show($id)
    {
        $hospital = Hospital::with(['requests' => fn ($q) => $q->latest()->take(6)])->findOrFail($id);

        $donorCounts = \App\Models\Donor::where('is_available', true)
            ->selectRaw('blood_group, count(*) as total')
            ->groupBy('blood_group')->pluck('total', 'blood_group');

        return view('hospitals.show', compact('hospital', 'donorCounts'));
    }

    /** Leaflet map: hospitals + donors + live request hotspots across Bangladesh. */
    public function map()
    {
        $hospitals = Hospital::where('is_active', true)
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->get(['id', 'name', 'division', 'district', 'type', 'latitude', 'longitude', 'phone', 'has_blood_bank']);

        $donors = \App\Models\Donor::with('user')
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->get();

        $requests = \App\Models\BloodRequest::with('hospital')
            ->whereIn('status', \App\Models\BloodRequest::ACTIVE_STATUSES)
            ->get();

        // Pre-built JSON payloads keep the Blade template simple and safe.
        $hospitalMarkers = $hospitals->map(fn (Hospital $h) => [
            'id' => $h->id, 'name' => $h->name, 'division' => $h->division,
            'district' => $h->district, 'type' => $h->type,
            'lat' => (float) $h->latitude, 'lng' => (float) $h->longitude,
            'phone' => $h->phone, 'blood_bank' => (bool) $h->has_blood_bank,
        ])->values()->all();

        $donorMarkers = $donors->map(fn ($d) => [
            'lat' => (float) $d->latitude, 'lng' => (float) $d->longitude,
            'name' => $d->user?->name ?? 'Donor', 'group' => $d->blood_group,
            'city' => $d->city, 'division' => $d->division,
            'available' => (bool) $d->is_available,
            'url' => route('donors.show', $d->id),
        ])->values()->all();

        $requestMarkers = $requests->filter(fn ($r) => $r->hospital?->latitude && $r->hospital?->longitude)
            ->map(fn ($r) => [
                'lat' => (float) $r->hospital->latitude, 'lng' => (float) $r->hospital->longitude,
                'group' => $r->blood_group, 'status' => $r->statusLabel(),
                'hospital' => $r->hospital->name, 'division' => $r->hospital->division,
                'code' => $r->code, 'units' => $r->units_needed,
                'url' => route('requests.show', $r->id),
            ])->values()->all();

        return view('map.index', compact(
            'hospitals', 'donors', 'requests',
            'hospitalMarkers', 'donorMarkers', 'requestMarkers'
        ));
    }
}
