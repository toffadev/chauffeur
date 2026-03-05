<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id',
        'provider',
        'transaction_id',
        'amount',
        'status',
        'raw_response'
    ];

    protected $casts = [
        'raw_response' => 'array',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
