<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'hospital_id', 'phone',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function donorProfile()
    {
        return $this->hasOne(Donor::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function donationHistory()
    {
        return $this->hasMany(DonationHistory::class, 'donor_id');
    }

    public function requestsMade()
    {
        return $this->hasMany(BloodRequest::class, 'requester_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDonor(): bool
    {
        return $this->role === 'donor';
    }

    public function isRecipient(): bool
    {
        return $this->role === 'recipient';
    }

    public function isHospital(): bool
    {
        return $this->role === 'hospital';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin'    => 'Blood Bank Admin',
            'hospital' => 'Hospital Staff',
            'donor'    => 'Donor',
            default    => 'Patient Family',
        };
    }

    /** Where this user should land after login. */
    public function homeRoute(): string
    {
        return $this->isHospital() ? 'hospital.dashboard' : 'dashboard';
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
