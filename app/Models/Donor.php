<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blood_group',
        'address',
        'city',
        'division',
        'state',
        'latitude',
        'longitude',
        'hospital_affiliation',
        'medical_notes',
        'is_available',
        'last_donation_date',
        'total_donations',
    ];

    protected $casts = [
        'is_available'       => 'boolean',
        'last_donation_date' => 'date',
        'total_donations'    => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Minimum days between two donations (WHO guideline ≈ 56 days). */
    public const DONATION_COOLDOWN_DAYS = 56;

    /** Whether this donor may donate again today. */
    public function isEligible(): bool
    {
        if (!$this->is_available) {
            return false;
        }
        if (empty($this->last_donation_date)) {
            return true;
        }
        return $this->last_donation_date->lt(now()->subDays(self::DONATION_COOLDOWN_DAYS));
    }

    /** Date on which the donor becomes eligible again (null if already eligible). */
    public function eligibleAfter(): ?\Carbon\Carbon
    {
        if (empty($this->last_donation_date)) {
            return null;
        }
        $eligible = $this->last_donation_date->copy()->addDays(self::DONATION_COOLDOWN_DAYS);
        return $eligible->isFuture() ? $eligible : null;
    }

    public function donations()
    {
        return $this->hasMany(DonationHistory::class);
    }

    public function assignedRequests()
    {
        return $this->hasMany(BloodRequest::class, 'assigned_donor_id');
    }

    /** Active commitment: a donor should only hold one live donation at a time. */
    public function activeCommitment(): ?BloodRequest
    {
        return $this->assignedRequests()
            ->whereIn('status', ['donor_accepted', 'donated'])
            ->latest()
            ->first();
    }

    public function badge(): string
    {
        $n = (int) $this->total_donations;
        return match (true) {
            $n >= 10 => 'Platinum Hero',
            $n >= 5  => 'Gold Hero',
            $n >= 3  => 'Silver Hero',
            $n >= 1  => 'Bronze Hero',
            default  => 'New Donor',
        };
    }

    public function getDistanceAttribute()
    {
        return $this->exists ? $this->calculateDistance() : null;
    }

    private function calculateDistance()
    {
        if (empty($this->latitude) || empty($this->longitude)) {
            return null;
        }

        // Default to a reference point if none provided in context
        $refLat = request()->input('lat', '28.6139');
        $refLng = request()->input('lng', '77.2090');

        $lat1 = deg2rad($this->latitude);
        $lon1 = deg2rad($this->longitude);
        $lat2 = deg2rad($refLat);
        $lon2 = deg2rad($refLng);

        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round(6371 * $c, 2); // Distance in km
    }

    public static function searchByBloodGroup(string $bloodGroup, ?float $lat = null, ?float $lng = null, int $radiusKm = 50): array
    {
        $query = static::where('blood_group', $bloodGroup)
            ->where('is_available', true)
            ->with('user')
            ->get();

        if ($lat !== null && $lng !== null) {
            $query = $query->filter(function ($donor) use ($lat, $lng, $radiusKm) {
                if (empty($donor->latitude) || empty($donor->longitude)) {
                    return false;
                }

                $distance = $donor->calculateDistance();
                return $distance !== null && $distance <= $radiusKm;
            });

            // Sort by distance
            $query = $query->sortBy(function ($donor) use ($lat, $lng) {
                if (empty($donor->latitude) || empty($donor->longitude)) {
                    return 99999;
                }

                $lat1 = deg2rad($donor->latitude);
                $lon1 = deg2rad($donor->longitude);
                $lat2 = deg2rad($lat);
                $lon2 = deg2rad($lng);

                $dlat = $lat2 - $lat1;
                $dlon = $lon2 - $lon1;

                $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
                $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

                return 6371 * $c;
            });
        }

        return $query->values()->all();
    }
}
