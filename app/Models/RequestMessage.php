<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A chat message on a blood request thread. */
class RequestMessage extends Model
{
    protected $fillable = ['blood_request_id', 'user_id', 'body', 'is_system'];

    protected $casts = ['is_system' => 'boolean'];

    public function request()
    {
        return $this->belongsTo(BloodRequest::class, 'blood_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roleLabel(): string
    {
        return match ($this->user?->role) {
            'admin'    => 'Blood Bank Admin',
            'hospital' => $this->user?->hospital?->name ?? 'Hospital',
            'donor'    => 'Donor',
            default    => 'Patient Family',
        };
    }
}
