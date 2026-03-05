@extends('layouts.client')

@section('title', 'Confirmation de réservation')

@section('content')
<div class="min-h-screen pt-24 pb-16 bg-navy-950">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Statut --}}
        <div class="text-center mb-10 reveal active">
            @if($reservation->statut === 'confirmed')
                <div class="w-20 h-20 rounded-full bg-green-500/10 border-2 border-green-500/30 flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check" class="w-10 h-10 text-green-400"></i>
                </div>
                <h1 class="font-serif text-4xl font-bold mb-3">
                    Réservation <span class="text-green-400">confirmée</span> !
                </h1>
                <p class="text-gray-400">Votre paiement a bien été reçu. Vous recevrez un email de confirmation.</p>
            @elseif($reservation->statut === 'pending')
                <div class="w-20 h-20 rounded-full bg-yellow-500/10 border-2 border-yellow-500/30 flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="clock" class="w-10 h-10 text-yellow-400"></i>
                </div>
                <h1 class="font-serif text-4xl font-bold mb-3">
                    Paiement en <span class="text-yellow-400">cours</span>
                </h1>
                <p class="text-gray-400">Votre réservation est en attente de confirmation de paiement.</p>
            @else
                <div class="w-20 h-20 rounded-full bg-red-500/10 border-2 border-red-500/30 flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="x" class="w-10 h-10 text-red-400"></i>
                </div>
                <h1 class="font-serif text-4xl font-bold mb-3">
                    Réservation <span class="text-red-400">annulée</span>
                </h1>
                <p class="text-gray-400">Le paiement n'a pas abouti. Votre créneau a été libéré.</p>
            @endif
        </div>

        {{-- Récapitulatif complet --}}
        <div class="p-8 rounded-2xl bg-white/5 border border-white/10 mb-6 reveal">
            <h2 class="font-serif text-2xl font-bold mb-6 flex items-center space-x-2">
                <i data-lucide="file-text" class="w-6 h-6 text-gold-400"></i>
                <span>Récapitulatif</span>
            </h2>

            <div class="space-y-4">
                {{-- Numéro réservation --}}
                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">N° de réservation</span>
                    <span class="font-mono font-semibold text-gold-400">#{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>

                {{-- Client --}}
                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Client</span>
                    <span class="font-semibold">{{ $reservation->nom_client }}</span>
                </div>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Email</span>
                    <span>{{ $reservation->email }}</span>
                </div>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Téléphone</span>
                    <span>{{ $reservation->telephone }}</span>
                </div>

                {{-- Créneau --}}
                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Date</span>
                    <span class="font-semibold capitalize">
                        {{ $reservation->availability->date->translatedFormat('l d MMMM Y') }}
                    </span>
                </div>

                <div class="flex justify-between items-center py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Horaire</span>
                    <span class="font-semibold text-gold-400">
                        {{ \Carbon\Carbon::parse($reservation->availability->start_time)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($reservation->availability->end_time)->format('H:i') }}
                    </span>
                </div>

                {{-- Trajet --}}
                <div class="flex justify-between items-start py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Départ</span>
                    <span class="text-right max-w-xs">{{ $reservation->lieu_depart }}</span>
                </div>

                <div class="flex justify-between items-start py-3 border-b border-white/10">
                    <span class="text-gray-400 text-sm">Destination</span>
                    <span class="text-right max-w-xs">{{ $reservation->destination }}</span>
                </div>

                @if($reservation->distance_km)
                    <div class="flex justify-between items-center py-3 border-b border-white/10">
                        <span class="text-gray-400 text-sm">Distance</span>
                        <span>{{ $reservation->distance_km }} km</span>
                    </div>
                @endif

                {{-- Montant --}}
                <div class="flex justify-between items-center py-4 bg-gold-400/5 rounded-xl px-4 mt-2">
                    <span class="font-semibold text-lg">Montant payé</span>
                    <span class="font-serif text-3xl font-bold text-gold-400">
                        {{ number_format($reservation->montant, 2) }} €
                    </span>
                </div>

                {{-- Statut paiement --}}
                @if($reservation->payment)
                    <div class="flex justify-between items-center py-3">
                        <span class="text-gray-400 text-sm">Statut paiement</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $reservation->payment->status === 'succeeded' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                            {{ $reservation->payment->status === 'succeeded' ? 'Payé' : ucfirst($reservation->payment->status) }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row gap-4 reveal">
            @if($reservation->statut === 'confirmed')
                <a href="{{ route('reservation.pdf', $reservation) }}"
                   class="flex-1 flex items-center justify-center space-x-2 px-6 py-4 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-bold rounded-full hover:from-gold-400 hover:to-gold-500 transition-all">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    <span>Télécharger le reçu PDF</span>
                </a>
            @endif

            <a href="{{ route('home') }}"
               class="flex-1 flex items-center justify-center space-x-2 px-6 py-4 border border-white/20 text-white rounded-full hover:bg-white/5 transition-all">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span>Retour à l'accueil</span>
            </a>
        </div>
    </div>
</div>
@endsection