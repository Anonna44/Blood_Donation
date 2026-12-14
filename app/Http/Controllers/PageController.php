<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\Donor;
use App\Models\Hospital;

/**
 * Public pages: landing, how-it-works, certificate verification.
 */
class PageController extends Controller
{
    public function landing()
    {
        $stats = [
            'donors'    => Donor::count(),
            'available' => Donor::where('is_available', true)->count(),
            'hospitals' => Hospital::where('is_active', true)->count(),
            'lives'     => BloodRequest::where('status', 'fulfilled')->sum('units_needed'),
            'active'    => BloodRequest::whereIn('status', BloodRequest::ACTIVE_STATUSES)->count(),
        ];

        $featured = Hospital::where('is_active', true)->where('has_blood_bank', true)
            ->orderBy('division')->take(6)->get();

        $stock = BloodStock::orderBy('blood_group')->get();
        $recent = BloodRequest::with('hospital')->where('status', 'fulfilled')->latest('fulfilled_at')->take(4)->get();

        return view('landing', compact('stats', 'featured', 'stock', 'recent'));
    }

    public function howItWorks()
    {
        return view('how-it-works');
    }

    public function verifyForm()
    {
        return view('verify.index', ['certificate' => null, 'error' => null]);
    }

    public function verifyLookup(\Illuminate\Http\Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:60']);

        $certificate = BloodRequest::with(['hospital', 'assignedDonor.user'])
            ->where('verification_code', strtoupper(trim($data['code'])))
            ->where('status', 'fulfilled')
            ->first();

        if (!$certificate) {
            return back()->withInput()->with('error', 'No certificate found for that code. Please check and try again.');
        }

        return view('verify.index', ['certificate' => $certificate, 'error' => null]);
    }

    public function verifyShow(string $code)
    {
        $certificate = BloodRequest::with(['hospital', 'assignedDonor.user'])
            ->where('verification_code', strtoupper($code))
            ->where('status', 'fulfilled')
            ->firstOrFail();

        return view('verify.index', ['certificate' => $certificate, 'error' => null]);
    }
}
