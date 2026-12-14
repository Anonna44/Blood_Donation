<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model
{
    protected $fillable = ['blood_group', 'units_available', 'min_threshold'];

    protected $casts = [
        'units_available' => 'integer',
        'min_threshold'   => 'integer',
    ];

    public function isLow(): bool
    {
        return $this->units_available <= $this->min_threshold;
    }

    public static function forGroup(string $group): ?self
    {
        return static::where('blood_group', $group)->first();
    }

    /** Decrement stock on a fulfilled donation; never below 0. */
    public function consume(int $units): void
    {
        $this->units_available = max(0, $this->units_available - $units);
        $this->save();
    }

    /** Restock (admin). */
    public function restock(int $units): void
    {
        $this->units_available += $units;
        $this->save();
    }
}