<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One immutable line of a request's audit trail. */
class RequestActivity extends Model
{
    protected $fillable = ['blood_request_id', 'user_id', 'action', 'description'];

    public function request()
    {
        return $this->belongsTo(BloodRequest::class, 'blood_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function icon(): string
    {
        return match ($this->action) {
            'created'        => 'fa-paper-plane',
            'approved'       => 'fa-circle-check',
            'rejected'       => 'fa-circle-xmark',
            'donor_accepted' => 'fa-hand-holding-droplet',
            'donor_declined' => 'fa-user-slash',
            'donated'        => 'fa-syringe',
            'confirmed'      => 'fa-signature',
            'fulfilled'      => 'fa-award',
            'message'        => 'fa-comment-dots',
            'cancelled'      => 'fa-ban',
            default          => 'fa-circle-info',
        };
    }
}
