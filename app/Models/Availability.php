<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Availability extends Model
{
    protected $fillable = [
        'driver_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'note',
        'tarif_type',
        'tarif_valeur',
    ];

    protected $casts = [
        'date'       => 'date',
        'start_time' => 'datetime:H:i',
        'end_time'   => 'datetime:H:i',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }

    // ─── Calcul de la durée en heures ────────────────────────
    public function getDureeHeuresAttribute(): float
    {
        $start = Carbon::parse($this->start_time);
        $end   = Carbon::parse($this->end_time);
        return round($start->floatDiffInHours($end), 2);
    }

    // ─── Calcul du montant estimé (sans distance) ────────────
    // Pour tarif_type = 'distance', le montant sera recalculé
    // côté contrôleur une fois que le client saisit ses adresses.
    public function getMontantEstimeAttribute(): float
    {
        return match ($this->tarif_type) {
            'horaire'  => $this->tarif_valeur * $this->duree_heures,
            'fixe'     => $this->tarif_valeur,
            'distance' => 0, // calculé dynamiquement
            default    => 0,
        };
    }

    // ─── Label lisible du type de tarif ──────────────────────
    public function getTarifLabelAttribute(): string
    {
        return match ($this->tarif_type) {
            'horaire'  => number_format($this->tarif_valeur, 2) . ' €/heure',
            'fixe'     => number_format($this->tarif_valeur, 2) . ' € forfait',
            'distance' => number_format($this->tarif_valeur, 2) . ' €/km',
            default    => 'N/A',
        };
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
