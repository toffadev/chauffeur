@extends('layouts.client')

@section('title', 'Réservation — Vos informations')

@section('content')
<div class="min-h-screen pt-24 pb-16 bg-navy-950">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Back --}}
        <a href="{{ route('reservation.index') }}"
           class="inline-flex items-center space-x-2 text-gray-400 hover:text-gold-400 transition-colors mb-8">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Retour aux créneaux</span>
        </a>

        {{-- Récapitulatif créneau --}}
        <div class="mb-8 p-6 rounded-2xl bg-gold-400/5 border border-gold-400/30">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl bg-gold-400/10 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="calendar-check" class="w-6 h-6 text-gold-400"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-400 uppercase tracking-wider mb-1">Créneau sélectionné</p>
                    <p class="font-serif text-xl font-bold capitalize">
                        {{ $availability->date->translatedFormat('l d MMMM Y') }}
                    </p>
                    <p class="text-gold-400 font-semibold">
                        {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}
                        ({{ $availability->duree_heures }}h)
                    </p>
                    <p class="text-sm text-gray-400 mt-1">{{ $availability->tarif_label }}</p>
                </div>
                @if($availability->tarif_type !== 'distance')
                    <div class="text-right">
                        <p class="text-sm text-gray-400">Montant estimé</p>
                        <p class="font-serif text-2xl font-bold text-gold-400">
                            {{ number_format($availability->montant_estime, 2) }} €
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Formulaire --}}
        <div class="p-8 rounded-2xl bg-white/5 border border-white/10">
            <h1 class="font-serif text-3xl font-bold mb-8">
                Vos <span class="gold-gradient-text">informations</span>
            </h1>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-900/30 border border-red-500/30 text-red-300 text-sm">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="flex items-center space-x-2">
                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                <span>{{ $error }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reservation.store') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="availability_id" value="{{ $availability->id }}">

                {{-- Nom --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nom complet *</label>
                    <input type="text" name="nom_client" value="{{ old('nom_client') }}"
                           placeholder="Jean Dupont" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Téléphone --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Téléphone *</label>
                    <input type="tel" name="telephone" value="{{ old('telephone') }}"
                           placeholder="+33 6 XX XX XX XX" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Email --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="vous@example.com" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Lieu de départ --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Lieu de départ *</label>
                    <input type="text" name="lieu_depart" value="{{ old('lieu_depart') }}"
                           placeholder="15 rue de la Paix, Paris" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors"
                           id="lieu_depart">
                </div>

                {{-- Destination --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Destination *</label>
                    <input type="text" name="destination" value="{{ old('destination') }}"
                           placeholder="Aéroport CDG Terminal 2" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors"
                           id="destination">
                </div>

                {{-- Champ distance (tarif distance uniquement) --}}
                @if($availability->tarif_type === 'distance')
                    <div class="mb-5" id="distance-block">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Distance estimée (km) *
                        </label>
                        <input type="number" name="distance_km" id="distance_km"
                               value="{{ old('distance_km') }}" min="1" step="0.1"
                               placeholder="Ex: 25"
                               class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                        <p class="text-xs text-gray-500 mt-1">Tarif : {{ $availability->tarif_label }}</p>
                    </div>

                    {{-- Montant dynamique distance --}}
                    <div id="montant-preview" class="mb-6 p-4 rounded-xl bg-gold-400/5 border border-gold-400/20 hidden">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Montant estimé</span>
                            <span class="font-serif text-2xl font-bold text-gold-400" id="montant-value">—</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Montant définitif confirmé par le chauffeur</p>
                    </div>
                @else
                    <input type="hidden" name="distance_km" value="">
                @endif

                {{-- Récapitulatif montant (tarif fixe/horaire) --}}
                @if($availability->tarif_type !== 'distance')
                    <div class="mb-6 p-4 rounded-xl bg-gold-400/5 border border-gold-400/20">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total à régler</span>
                            <span class="font-serif text-2xl font-bold text-gold-400">
                                {{ number_format($availability->montant_estime, 2) }} €
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Paiement sécurisé via Stripe</p>
                    </div>
                @endif

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-4 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-bold text-lg rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105 flex items-center justify-center space-x-3">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                    <span>Procéder au paiement</span>
                </button>

                <div class="flex justify-center space-x-6 mt-4 text-xs text-gray-500">
                    <div class="flex items-center space-x-1">
                        <i data-lucide="lock" class="w-3 h-3"></i>
                        <span>Paiement sécurisé SSL</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <i data-lucide="shield" class="w-3 h-3"></i>
                        <span>Stripe Checkout</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($availability->tarif_type === 'distance')
<script>
    const distanceInput  = document.getElementById('distance_km');
    const montantPreview = document.getElementById('montant-preview');
    const montantValue   = document.getElementById('montant-value');

    let timer;
    distanceInput?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            const km = parseFloat(distanceInput.value);
            if (!km || km <= 0) { montantPreview.classList.add('hidden'); return; }

            const res = await fetch('{{ route('reservation.calcul_montant') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    availability_id: {{ $availability->id }},
                    distance_km: km
                }),
            });
            const data = await res.json();
            montantValue.textContent = data.montant + ' €';
            montantPreview.classList.remove('hidden');
        }, 400);
    });
</script>
@endif
@endpush