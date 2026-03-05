<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Availability::orderBy('date')->orderBy('start_time');

        if ($request->filled('month')) {
            $query->whereYear('date', substr($request->month, 0, 4))
                ->whereMonth('date', substr($request->month, 5, 2));
        } else {
            $query->whereYear('date', now()->year)
                ->whereMonth('date', now()->month);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $availabilities = $query->paginate(10)->withQueryString();

        $months = collect();
        for ($i = -3; $i <= 6; $i++) {
            $months->push(now()->startOfMonth()->addMonths($i));
        }

        return view('admin.availabilities.index', compact('availabilities', 'months'));
    }

    public function create()
    {
        $defaultDate = request('date'); // récupère ?date=YYYY-MM-DD si présent
        return view('admin.availabilities.form', compact('defaultDate'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'           => ['required', 'date', 'after_or_equal:today'],
            'start_time'     => ['required', 'date_format:H:i'],
            'end_time'       => ['required', 'date_format:H:i', 'after:start_time'],
            'tarif_type'     => ['required', 'in:horaire,fixe,distance'],
            'tarif_valeur'   => ['required', 'numeric', 'min:0'],
            'note'           => ['nullable', 'string', 'max:500'],
            'recurrence_end' => ['nullable', 'date', 'after:date'],
        ]);

        if ($request->boolean('recurring') && $request->filled('recurrence_end')) {
            $this->createRecurring($request);
        } else {
            Availability::create([
                'driver_id'    => 1,
                'date'         => $request->date,
                'start_time'   => $request->start_time,
                'end_time'     => $request->end_time,
                'status'       => 'available',
                'tarif_type'   => $request->tarif_type,
                'tarif_valeur' => $request->tarif_valeur,
                'note'         => $request->note,
            ]);
        }

        return redirect()->route('admin.availabilities.index')
            ->with('success', 'Créneau(x) créé(s) avec succès.');
    }

    public function edit(string $id)
    {
        $availability = Availability::findOrFail($id);
        return view('admin.availabilities.form', compact('availability'));
    }

    public function update(Request $request, string $id)
    {
        $availability = Availability::findOrFail($id);

        if ($availability->status === 'reserved') {
            return back()->with('error', 'Ce créneau est réservé et ne peut pas être modifié.');
        }

        $request->validate([
            'date'         => ['required', 'date'],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'status'       => ['required', 'in:available,blocked'],
            'tarif_type'   => ['required', 'in:horaire,fixe,distance'],
            'tarif_valeur' => ['required', 'numeric', 'min:0'],
            'note'         => ['nullable', 'string', 'max:500'],
        ]);

        $availability->update([
            'date'         => $request->date,
            'start_time'   => $request->start_time,
            'end_time'     => $request->end_time,
            'status'       => $request->status,
            'tarif_type'   => $request->tarif_type,
            'tarif_valeur' => $request->tarif_valeur,
            'note'         => $request->note,
        ]);

        return redirect()->route('admin.availabilities.index')
            ->with('success', 'Créneau modifié avec succès.');
    }

    public function destroy(string $id)
    {
        $availability = Availability::findOrFail($id);

        if ($availability->status === 'reserved') {
            return back()->with('error', 'Impossible de supprimer un créneau réservé.');
        }

        $availability->delete();

        return redirect()->route('admin.availabilities.index')
            ->with('success', 'Créneau supprimé.');
    }

    private function createRecurring(Request $request): void
    {
        $current = \Carbon\Carbon::parse($request->date);
        $end     = \Carbon\Carbon::parse($request->recurrence_end);
        $type    = $request->recurrence_type;

        while ($current->lte($end)) {
            $shouldCreate = match ($type) {
                'weekdays' => $current->isWeekday(),
                'weekly'   => $current->dayOfWeek === \Carbon\Carbon::parse($request->date)->dayOfWeek,
                default    => true,
            };

            if ($shouldCreate) {
                $exists = Availability::where('driver_id', 1)
                    ->where('date', $current->toDateString())
                    ->where('start_time', $request->start_time)
                    ->exists();

                if (!$exists) {
                    Availability::create([
                        'driver_id'    => 1,
                        'date'         => $current->toDateString(),
                        'start_time'   => $request->start_time,
                        'end_time'     => $request->end_time,
                        'status'       => 'available',
                        'tarif_type'   => $request->tarif_type,
                        'tarif_valeur' => $request->tarif_valeur,
                        'note'         => $request->note,
                    ]);
                }
            }

            $current->addDay();
        }
    }

    public function calendarFeed(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date',
        ]);

        $availabilities = Availability::with('reservation')
            ->whereBetween('date', [
                Carbon::parse($request->start)->toDateString(),
                Carbon::parse($request->end)->toDateString(),
            ])
            ->orderBy('start_time')
            ->get();

        $events = $availabilities->map(function ($slot) {
            // Couleur selon le statut
            $color = match ($slot->status) {
                'available' => '#16a34a',  // vert
                'reserved'  => '#dc2626',  // rouge
                'blocked'   => '#6b7280',  // gris
                default     => '#6b7280',
            };

            // Label du tarif
            $tarifLabel = match ($slot->tarif_type) {
                'horaire'  => number_format($slot->tarif_valeur, 2) . '€/h',
                'distance' => number_format($slot->tarif_valeur, 2) . '€/km',
                default    => number_format($slot->montant_estime, 2) . '€',
            };

            // Titre affiché sur l'événement
            $title = match ($slot->status) {
                'available' => '✓ ' . $tarifLabel,
                'reserved'  => '⊗ ' . ($slot->reservation?->nom_client ?? 'Réservé'),
                'blocked'   => '✕ Bloqué',
                default     => $slot->status,
            };

            return [
                'id'                => $slot->id,
                'title'             => $title,
                'start'             => $slot->date->format('Y-m-d') . 'T' . Carbon::parse($slot->start_time)->format('H:i:s'),
                'end'               => $slot->date->format('Y-m-d') . 'T' . Carbon::parse($slot->end_time)->format('H:i:s'),
                'backgroundColor'   => $color,
                'borderColor'       => $color,
                'textColor'         => '#ffffff',
                'extendedProps'     => [
                    'status'         => $slot->status,
                    'tarif_type'     => $slot->tarif_type,
                    'tarif_valeur'   => $slot->tarif_valeur,
                    'montant_estime' => $slot->montant_estime,
                    'note'           => $slot->note,
                    'reservation'    => $slot->reservation ? [
                        'id'         => $slot->reservation->id,
                        'nom_client' => $slot->reservation->nom_client,
                        'telephone'  => $slot->reservation->telephone,
                        'email'      => $slot->reservation->email,
                    ] : null,
                ],
            ];
        });

        return response()->json($events);
    }
}
