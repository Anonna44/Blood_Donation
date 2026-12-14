<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\Donor;
use Illuminate\Support\Collection;

/**
 * Smart donor matching engine.
 *
 * Scores every available, eligible donor of the required blood group and returns
 * them ranked by a composite score (distance + experience + recency). The admin
 * can then pick the best candidate (or let the system auto-assign the top one).
 */
class MatchingService
{
    /**
     * @return Collection<int, Donor>  sorted best-first, each with ->score and ->distance_km
     */
    public function candidates(BloodRequest $request, ?float $lat = null, ?float $lng = null): Collection
    {
        $donors = Donor::with('user')
            ->where('blood_group', $request->blood_group)
            ->where('is_available', true)
            ->get();

        // Exclude the requester (a donor must never be assigned to their own request)
        $requesterDonorId = Donor::where('user_id', $request->requester_id)->value('id');

        $scored = $donors
            ->reject(fn (Donor $d) => $requesterDonorId && $d->id === $requesterDonorId)
            ->map(function (Donor $donor) use ($lat, $lng) {
                $distance = null;
                if ($lat !== null && $lng !== null && !empty($donor->latitude) && !empty($donor->longitude)) {
                    $distance = $this->distance((float) $donor->latitude, (float) $donor->longitude, $lat, $lng);
                }

                // Composite score (higher = better). Weights are deliberately simple & tunable.
                $score = 0;

                // Distance (closer = better). 0-40 points, decays with distance.
                if ($distance !== null) {
                    $score += max(0, 40 - ($distance / 2));   // 40 pts at 0 km, 0 pts at 80 km
                } else {
                    $score += 10;   // unknown location gets a small baseline
                }

                // Experience: more past donations = more reliable. 0-20 points.
                $score += min(20, (int) ($donor->total_donations * 4));

                // Eligibility bonus: eligible donors get +25, ineligible (recent donation) 0.
                if ($donor->isEligible()) {
                    $score += 25;
                }

                // Recency: donated recently-ish but not too recently → +15 (active donor).
                if ($donor->last_donation_date) {
                    $days = $donor->last_donation_date->diffInDays(now());
                    if ($days >= 56 && $days <= 180) {
                        $score += 15;
                    }
                }

                $donor->score       = round($score, 1);
                $donor->distance_km = $distance !== null ? round($distance, 2) : null;
                return $donor;
            })
            ->sortByDesc('score')
            ->values();

        return $scored;
    }

    /** Auto-assign the top candidate if none chosen. Returns assigned donor or null. */
    public function autoAssign(BloodRequest $request, ?float $lat = null, ?float $lng = null): ?Donor
    {
        if ($request->assigned_donor_id) {
            return $request->assignedDonor;
        }

        $top = $this->candidates($request, $lat, $lng)
            ->first(fn (Donor $d) => $d->isEligible());

        if ($top) {
            $request->update(['assigned_donor_id' => $top->id]);
            return $top->fresh('user');
        }
        return null;
    }

    private function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $lat1 = deg2rad($lat1); $lng1 = deg2rad($lng1);
        $lat2 = deg2rad($lat2); $lng2 = deg2rad($lng2);
        $dlat = $lat2 - $lat1; $dlng = $lng2 - $lng1;
        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlng / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return 6371 * $c;
    }
}