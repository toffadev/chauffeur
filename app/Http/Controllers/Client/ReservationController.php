<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Webhook;

class ReservationController extends Controller
{
    // 1. Page agenda : liste des créneaux du mois
    public function index(Request $request)
    {
        $driver = Driver::find(1);

        $mois  = $request->integer('mois', now()->month);
        $annee = $request->integer('annee', now()->year);

        // Navigation mois suivant / précédent
        $currentDate = Carbon::createFromDate($annee, $mois, 1);
        $prevMonth   = $currentDate->copy()->subMonth();
        $nextMonth   = $currentDate->copy()->addMonth();

        // Tous les créneaux du mois (disponibles + réservés/bloqués)
        $availabilities = Availability::where('driver_id', 1)
            ->whereMonth('date', $mois)
            ->whereYear('date', $annee)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($a) => $a->date->format('Y-m-d'));

        return view('client.reservation', compact(
            'driver',
            'availabilities',
            'currentDate',
            'prevMonth',
            'nextMonth'
        ));
    }

    // 2. Page formulaire de réservation (créneau sélectionné)
    public function booking(Availability $availability)
    {
        // Refuser si le créneau n'est plus disponible
        if ($availability->status !== 'available') {
            return redirect()->route('reservation.index')
                ->with('error', 'Ce créneau n\'est plus disponible.');
        }

        $driver = Driver::find(1);

        return view('client.booking', compact('driver', 'availability'));
    }

    // 3. Calcul dynamique du montant (AJAX — tarif distance)
    public function calculMontant(Request $request)
    {
        $request->validate([
            'availability_id' => 'required|exists:availabilities,id',
            'distance_km'     => 'required|numeric|min:0',
        ]);

        $availability = Availability::findOrFail($request->availability_id);

        $montant = match ($availability->tarif_type) {
            'horaire'  => $availability->tarif_valeur * $availability->duree_heures,
            'fixe'     => $availability->tarif_valeur,
            'distance' => $availability->tarif_valeur * $request->distance_km,
            default    => 0,
        };

        return response()->json([
            'montant'     => number_format($montant, 2),
            'tarif_type'  => $availability->tarif_type,
            'tarif_label' => $availability->tarif_label,
        ]);
    }

    // 4. Soumission du formulaire → création réservation + Stripe
    public function store(Request $request)
    {
        // On récupère d'abord l'availability (sans lock)
        $availability = Availability::find($request->availability_id);

        if (!$availability) {
            return redirect()->route('reservation.index')
                ->with('error', 'Créneau invalide.');
        }

        $rules = [
            'availability_id' => 'required|exists:availabilities,id',
            'nom_client'      => 'required|string|max:255',
            'telephone'       => 'required|string|max:20',
            'email'           => 'required|email|max:255',
            'lieu_depart'     => 'required|string|max:255',
            'destination'     => 'required|string|max:255',
        ];

        // 🔥 Validation conditionnelle sécurisée
        if ($availability->tarif_type === 'distance') {
            $rules['distance_km'] = 'required|numeric|min:0.1|max:2000';
        } else {
            $rules['distance_km'] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules);

        try {
            $reservation = DB::transaction(function () use ($validated) {

                // Verrouillage pour éviter les doublons concurrents
                $availability = Availability::where('id', $validated['availability_id'])
                    ->where('status', 'available')
                    ->lockForUpdate()
                    ->firstOrFail();

                // Calcul du montant côté serveur
                $montant = match ($availability->tarif_type) {
                    'horaire'  => $availability->tarif_valeur * $availability->duree_heures,
                    'fixe'     => $availability->tarif_valeur,
                    'distance' => $availability->tarif_valeur * ($validated['distance_km'] ?? 0),
                    default    => 0,
                };

                // Création de la réservation
                $reservation = Reservation::create([
                    'driver_id'        => 1,
                    'availability_id'  => $availability->id,
                    'nom_client'       => $validated['nom_client'],
                    'telephone'        => $validated['telephone'],
                    'email'            => $validated['email'],
                    'lieu_depart'      => $validated['lieu_depart'],
                    'destination'      => $validated['destination'],
                    'distance_km'      => $validated['distance_km'] ?? null,
                    'montant'          => $montant,
                    'statut'           => 'pending',
                ]);

                // Bloquer le créneau temporairement
                $availability->update(['status' => 'reserved']);

                return $reservation;
            });

            // ── Création de la session Stripe Checkout ──────────
            Stripe::setApiKey(config('services.stripe.secret'));

            $driver = Driver::find(1);

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency'     => 'eur',
                        'unit_amount'  => (int) ($reservation->montant * 100), // centimes
                        'product_data' => [
                            'name' => 'Réservation — ' . $driver->nom,
                            'description' => sprintf(
                                '%s → %s | %s de %s à %s',
                                $reservation->lieu_depart,
                                $reservation->destination,
                                $reservation->availability->date->format('d/m/Y'),
                                Carbon::parse($reservation->availability->start_time)->format('H:i'),
                                Carbon::parse($reservation->availability->end_time)->format('H:i')
                            ),
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'customer_email' => $reservation->email,
                'success_url' => route('reservation.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'  => route('reservation.cancel') . '?reservation_id=' . $reservation->id,
                'metadata'    => ['reservation_id' => $reservation->id],
            ]);

            // Stocker l'ID de session Stripe
            $reservation->update(['stripe_session_id' => $session->id]);

            // Créer l'entrée Payment en pending
            Payment::create([
                'reservation_id' => $reservation->id,
                'provider'       => 'stripe',
                'transaction_id' => $session->id,
                'amount'         => $reservation->montant,
                'status'         => 'pending',
            ]);

            return redirect($session->url);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('reservation.index')
                ->with('error', 'Ce créneau vient d\'être réservé. Veuillez en choisir un autre.');
        } catch (\Exception $e) {
            Log::error('Erreur réservation : ' . $e->getMessage());
            return redirect()->route('reservation.index')
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    // 5. Retour Stripe — Succès
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('home');
        }

        Stripe::setApiKey(config('services.stripe.secret'));
        $session = StripeSession::retrieve($sessionId);

        $reservation = Reservation::where('stripe_session_id', $sessionId)->first();

        if ($reservation && $session->payment_status === 'paid') {
            $reservation->update(['statut' => 'confirmed']);
            $reservation->payment?->update([
                'status'       => 'succeeded',
                'raw_response' => json_encode($session->toArray()),
            ]);
        }

        return redirect()->route('reservation.confirmation', $reservation);
    }

    // 6. Retour Stripe — Annulation
    public function cancel(Request $request)
    {
        $reservation = Reservation::find($request->get('reservation_id'));

        if ($reservation && $reservation->statut === 'pending') {
            $reservation->update(['statut' => 'cancelled']);
            $reservation->availability?->update(['status' => 'available']);
            $reservation->payment?->update(['status' => 'failed']);
        }

        return redirect()->route('reservation.index')
            ->with('error', 'Paiement annulé. Votre créneau a été libéré. Vous pouvez réessayer.');
    }

    // 7. Page de confirmation (après paiement réussi)
    public function confirmation(Reservation $reservation)
    {
        $reservation->load(['availability', 'payment', 'driver']);
        $driver = $reservation->driver;

        return view('client.confirmation', compact('reservation', 'driver'));
    }

    // 8. Téléchargement reçu PDF
    public function downloadPdf(Reservation $reservation)
    {
        $reservation->load(['availability', 'payment', 'driver']);

        $html = view('client.pdf.receipt', compact('reservation'))->render();

        // On utilise DomPDF (à installer)
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('recu-reservation-' . $reservation->id . '.pdf');
    }

    // 9. Webhook Stripe (vérification serveur)
    public function handleStripeWebhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session     = $event->data->object;
            $reservation = Reservation::where('stripe_session_id', $session->id)->first();

            if ($reservation) {
                $reservation->update(['statut' => 'confirmed']);
                $reservation->payment?->update([
                    'status'         => 'succeeded',
                    'transaction_id' => $session->payment_intent,
                    'raw_response'   => json_encode($session->toArray()),
                ]);
            }
        }

        if ($event->type === 'checkout.session.expired') {
            $session     = $event->data->object;
            $reservation = Reservation::where('stripe_session_id', $session->id)->first();

            if ($reservation && $reservation->statut === 'pending') {
                $reservation->update(['statut' => 'cancelled']);
                $reservation->availability?->update(['status' => 'available']);
                $reservation->payment?->update(['status' => 'failed']);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function calculItineraire(Request $request)
    {
        $request->validate([
            'depart_lon' => 'required|numeric',
            'depart_lat' => 'required|numeric',
            'dest_lon'   => 'required|numeric',
            'dest_lat'   => 'required|numeric',
        ]);

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . env('ORS_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post('https://api.openrouteservice.org/v2/directions/driving-car', [
                'coordinates' => [
                    [(float) $request->depart_lon, (float) $request->depart_lat],
                    [(float) $request->dest_lon,   (float) $request->dest_lat],
                ],
                'language' => 'fr',
                'units'    => 'km',
            ]);

            Log::info('ORS Response', [
                'status'  => $response->status(),
                'body'    => $response->body(),
            ]);

            $body = $response->json();

            // ── Gestion fine des erreurs ORS ──────────────────────────
            if (!$response->successful()) {
                $orsCode    = $body['error']['code']    ?? null;
                $orsMessage = $body['error']['message'] ?? 'Erreur ORS inconnue';

                // Code 2010 = point non routable (zone interdite, champ, tarmac…)
                if ($orsCode === 2010) {
                    return response()->json([
                        'error' => 'L\'une des adresses saisies n\'est pas accessible par la route (zone non carrossable). Veuillez préciser une adresse plus proche d\'une voie publique.',
                        'ors_code' => $orsCode,
                    ], 422);
                }

                return response()->json([
                    'error'    => 'Calcul d\'itinéraire impossible.',
                    'ors_code' => $orsCode,
                ], 422);
            }

            $summary = $response->json('routes.0.summary');

            if (!$summary) {
                Log::error('ORS summary vide', ['body' => $response->body()]);
                return response()->json(['error' => 'Réponse ORS invalide'], 422);
            }

            return response()->json([
                'distance_km'  => round($summary['distance'] * 10) / 10,
                'duration_sec' => $summary['duration'],
            ]);
        } catch (\Exception $e) {
            Log::error('calculItineraire exception: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Endpoint AJAX — créneaux disponibles d'un mois donné
    public function slots(Request $request)
    {
        $request->validate([
            'mois'  => 'required|integer|between:1,12',
            'annee' => 'required|integer|min:2024',
        ]);

        $slots = Availability::where('driver_id', 1)
            ->where('status', 'available')
            ->whereMonth('date', $request->mois)
            ->whereYear('date', $request->annee)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($a) => $a->date->format('Y-m-d'))
            ->map(fn($daySlots) => $daySlots->map(fn($slot) => [
                'id'             => $slot->id,
                'start'          => Carbon::parse($slot->start_time)->format('H:i'),
                'end'            => Carbon::parse($slot->end_time)->format('H:i'),
                'tarif_type'     => $slot->tarif_type,
                'tarif_label'    => $slot->tarif_label,
                'montant_estime' => $slot->montant_estime,
                'booking_url'    => route('reservation.booking', $slot->id),
            ]));

        // Jours qui ont au moins un créneau disponible (pour griser le calendrier)
        $availableDays = Availability::where('driver_id', 1)
            ->where('status', 'available')
            ->whereMonth('date', $request->mois)
            ->whereYear('date', $request->annee)
            ->pluck('date')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->unique()
            ->values();

        return response()->json([
            'slots'         => $slots,
            'availableDays' => $availableDays,
        ]);
    }
}
