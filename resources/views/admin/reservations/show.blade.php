@extends('layouts.admin')

@section('title', 'Réservation #' . str_pad($reservation->id, 4, '0', STR_PAD_LEFT))
@section('page-title', 'Réservation #' . str_pad($reservation->id, 4, '0', STR_PAD_LEFT))
@section('page-subtitle', 'Détail complet de la réservation')

@section('content')

{{-- MESSAGES FLASH --}}
@if(session('success'))
    <div class="mb-5 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center space-x-2">
        <i class="fas fa-check-circle flex-shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center space-x-2">
        <i class="fas fa-exclamation-circle flex-shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- FIL D'ARIANE --}}
<nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
    <a href="{{ route('admin.reservations.index') }}" class="hover:text-[#e8b84b] transition">Réservations</a>
    <i class="fas fa-chevron-right text-xs"></i>
    <span class="text-gray-700 font-medium">#{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</span>
</nav>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    {{-- ── COLONNE PRINCIPALE (2/3) ─────────────────────────────── --}}
    <div class="xl:col-span-2 space-y-5">

        {{-- INFOS CLIENT --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-blue-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Informations client</h2>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Nom</p>
                    <p class="text-sm font-medium text-gray-900">{{ $reservation->nom_client }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Email</p>
                    <a href="mailto:{{ $reservation->email }}" class="text-sm text-[#1a1a2e] hover:text-[#e8b84b] transition">
                        {{ $reservation->email }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Téléphone</p>
                    <a href="tel:{{ $reservation->telephone }}" class="text-sm text-[#1a1a2e] hover:text-[#e8b84b] transition">
                        {{ $reservation->telephone }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Date de réservation</p>
                    <p class="text-sm text-gray-700">{{ $reservation->created_at->translatedFormat('d M Y à H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- TRAJET --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-route text-green-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Trajet</h2>
            </div>
            <div class="p-6">
                <div class="flex flex-col gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-dot-circle text-green-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Départ</p>
                            <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $reservation->lieu_depart }}</p>
                        </div>
                    </div>
                    <div class="ml-4 border-l-2 border-dashed border-gray-200 h-4"></div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-red-500 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Destination</p>
                            <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $reservation->destination }}</p>
                        </div>
                    </div>

                    @if($reservation->distance_km)
                        <div class="flex items-start gap-3 mt-2 pt-3 border-t border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-road text-purple-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider">Distance</p>
                                <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $reservation->distance_km }} km</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- CRÉNEAU --}}
        @if($reservation->availability)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calendar-check text-[#e8b84b] text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Créneau réservé</h2>
            </div>
            <div class="p-6 grid grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Date</p>
                    <p class="text-sm font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($reservation->availability->date)->translatedFormat('D d M Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Début</p>
                    <p class="text-sm font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($reservation->availability->start_time)->format('H:i') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Fin</p>
                    <p class="text-sm font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($reservation->availability->end_time)->format('H:i') }}
                    </p>
                </div>

                {{-- Ajouter une 4e cellule dans la grille du créneau --}}
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Tarification</p>
                    <p class="text-sm font-medium text-gray-900">
                        {{ $reservation->availability->tarif_label }}
                    </p>
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- ── COLONNE LATÉRALE (1/3) ──────────────────────────────── --}}
    <div class="space-y-5">

        {{-- STATUT & MONTANT --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-purple-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Résumé</h2>
            </div>
            <div class="p-6 space-y-4">

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Statut</span>
                    @if($reservation->statut === 'confirmed')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Confirmée
                        </span>
                    @elseif($reservation->statut === 'pending')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span> En attente
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Annulée
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-sm text-gray-500">Montant</span>
                    <span class="text-lg font-bold text-gray-900">
                        {{ number_format($reservation->montant, 2, ',', ' ') }} €
                    </span>
                </div>

            </div>
        </div>

        {{-- PAIEMENT --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-credit-card text-[#e8b84b] text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Paiement</h2>
            </div>
            <div class="p-6">
                @if($reservation->payment)
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Provider</span>
                            <span class="font-medium capitalize text-gray-900">{{ $reservation->payment->provider }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Statut</span>
                            <span class="font-medium text-gray-900">{{ $reservation->payment->status }}</span>
                        </div>
                        @if($reservation->payment->transaction_id)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Transaction</span>
                            <span class="font-mono text-xs text-gray-600 truncate max-w-32">{{ $reservation->payment->transaction_id }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-sm pt-3 border-t border-gray-100">
                            <span class="text-gray-500">Montant payé</span>
                            <span class="font-bold text-gray-900">{{ number_format($reservation->payment->amount, 2, ',', ' ') }} €</span>
                        </div>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-clock text-gray-200 text-2xl mb-2 block"></i>
                        <p class="text-sm text-gray-400">Aucun paiement enregistré</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ACTIONS --}}
        @if($reservation->statut !== 'cancelled')
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-800">Actions</h2>
            </div>
            <div class="p-6 space-y-3">
                <form method="POST"
                      action="{{ route('admin.reservations.cancel', $reservation->id) }}"
                      onsubmit="return confirm('Annuler cette réservation ? Le créneau sera libéré.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="w-full flex items-center justify-center space-x-2 px-4 py-2.5 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm font-medium hover:bg-red-100 transition">
                        <i class="fas fa-ban"></i>
                        <span>Annuler la réservation</span>
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- RETOUR --}}
        <a href="{{ route('admin.reservations.index') }}"
           class="flex items-center justify-center space-x-2 px-4 py-2.5 border border-gray-300 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition w-full">
            <i class="fas fa-arrow-left text-xs"></i>
            <span>Retour à la liste</span>
        </a>

    </div>
</div>

@endsection