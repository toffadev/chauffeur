<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Availability;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['availability', 'payment'])->latest();

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par recherche (nom ou email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom_client', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        $reservations = $query->paginate(15)->withQueryString();

        // Compteurs pour les badges
        $counts = [
            'all'       => Reservation::count(),
            'pending'   => Reservation::where('statut', 'pending')->count(),
            'confirmed' => Reservation::where('statut', 'confirmed')->count(),
            'cancelled' => Reservation::where('statut', 'cancelled')->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'counts'));
    }

    public function show($id)
    {
        $reservation = Reservation::with(['availability', 'payment', 'driver'])->findOrFail($id);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function cancel($id)
    {
        $reservation = Reservation::with(['availability', 'payment'])->findOrFail($id);

        if ($reservation->statut === 'cancelled') {
            return back()->with('error', 'Cette réservation est déjà annulée.');
        }

        // ── Libérer le créneau ──────────────────────────────────
        if ($reservation->availability) {
            $reservation->availability->update(['status' => 'available']);
        }

        // ── Mettre à jour le paiement si existant ───────────────
        if ($reservation->payment && $reservation->payment->status !== 'failed') {
            $reservation->payment->update(['status' => 'failed']);
        }

        $reservation->update(['statut' => 'cancelled']);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation #' . str_pad($id, 4, '0', STR_PAD_LEFT) . ' annulée avec succès.');
    }
}
