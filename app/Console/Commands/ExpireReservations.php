<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;

class ExpireReservations extends Command
{
    protected $signature   = 'reservations:expire';
    protected $description = 'Annule les réservations pending de plus de 30 minutes';

    public function handle(): void
    {
        $expired = Reservation::where('statut', 'pending')
            ->where('created_at', '<', now()->subMinutes(30))
            ->with(['availability', 'payment'])
            ->get();

        foreach ($expired as $reservation) {
            $reservation->update(['statut' => 'cancelled']);
            $reservation->availability?->update(['status' => 'available']);
            $reservation->payment?->update(['status' => 'failed']);
        }

        $this->info("✅ {$expired->count()} réservation(s) expirée(s) annulées.");
    }
}
