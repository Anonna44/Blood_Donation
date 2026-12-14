<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationHistory extends Model
{
    use HasFactory;

    protected $table = 'donation_history';

    protected $fillable = [
        'donor_id',
        'request_id',
        'donation_date',
        'blood_group',
        'units_donated',
        'notes',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function request()
    {
        return $this->belongsTo(BloodRequest::class);
    }
}
