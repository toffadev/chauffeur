<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'driver_id',
        'availability_id',
        'nom_client',
        'telephone',
        'email',
        'lieu_depart',
        'destination',
        'distance_km',
        'montant',
        'statut',
        'stripe_session_id',
    ];

    protected $casts = [
        'montant'      => 'decimal:2',
        'distance_km'  => 'float',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function availability()
    {
        return $this->belongsTo(Availability::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
