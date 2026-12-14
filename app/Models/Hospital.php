<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'division', 'district', 'address', 'phone', 'email', 'type',
        'latitude', 'longitude', 'has_blood_bank', 'is_24_7', 'beds',
        'image', 'description', 'is_active',
    ];

    protected $casts = [
        'has_blood_bank' => 'boolean',
        'is_24_7'        => 'boolean',
        'is_active'      => 'boolean',
        'beds'           => 'integer',
    ];

    /** The 8 administrative divisions of Bangladesh. */
    public const DIVISIONS = [
        'Dhaka', 'Chattogram', 'Rajshahi', 'Khulna',
        'Sylhet', 'Barishal', 'Rangpur', 'Mymensingh',
    ];

    public function requests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'private' => 'Private',
            'trust'   => 'Trust / NGO',
            default   => 'Government',
        };
    }

    public function typeColor(): string
    {
        return match ($this->type) {
            'private' => 'primary',
            'trust'   => 'warning',
            default   => 'success',
        };
    }

    public function fullAddress(): string
    {
        return trim(implode(', ', array_filter([
            $this->address, $this->district, $this->division,
        ])));
    }

    /** google maps direction link */
    public function directionsUrl(): string
    {
        if ($this->latitude && $this->longitude) {
            return 'https://www.google.com/maps/dir/?api=1&destination=' . $this->latitude . ',' . $this->longitude;
        }
        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->name . ' ' . $this->district . ' Bangladesh');
    }
}
