@extends('layouts.client')

@section('title', 'Réservation — Vos informations')

@section('content')
<div class="min-h-screen pt-24 pb-16 bg-navy-950">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Retour --}}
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
                        {{ ucfirst($availability->date->translatedFormat('l d F Y')) }}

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

                {{-- Champs cachés --}}
                <input type="hidden" name="availability_id"  value="{{ $availability->id }}">
                <input type="hidden" name="distance_km"      id="distance_km_hidden">
                <input type="hidden" name="depart_lat"       id="depart_lat">
                <input type="hidden" name="depart_lon"       id="depart_lon">
                <input type="hidden" name="dest_lat"         id="dest_lat">
                <input type="hidden" name="dest_lon"         id="dest_lon">

                {{-- Nom --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Nom complet <span class="text-gold-400">*</span>
                    </label>
                    <input type="text" name="nom_client" value="{{ old('nom_client') }}"
                           placeholder="Jean Dupont" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Téléphone --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Téléphone <span class="text-gold-400">*</span>
                    </label>
                    <input type="tel" name="telephone" value="{{ old('telephone') }}"
                           placeholder="+33 6 XX XX XX XX" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Email --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Email <span class="text-gold-400">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="vous@example.com" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                </div>

                {{-- Séparateur --}}
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-white/10"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-4 bg-navy-950 text-xs text-gray-500 uppercase tracking-wider">
                            Détails du trajet
                        </span>
                    </div>
                </div>

                {{-- Lieu de départ avec autocomplétion BAN --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Lieu de départ <span class="text-gold-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <div class="w-3 h-3 rounded-full bg-green-400 ring-2 ring-green-400/30"></div>
                        </div>
                        <input type="text"
                               name="lieu_depart"
                               id="lieu_depart"
                               value="{{ old('lieu_depart') }}"
                               placeholder="Ex : 15 rue de la Paix, Paris"
                               required
                               autocomplete="off"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                        {{-- Dropdown suggestions départ --}}
                        <ul id="suggestions-depart"
                            class="absolute z-50 w-full mt-1 rounded-xl overflow-hidden border border-gold-400/20 shadow-2xl hidden">
                        </ul>
                    </div>
                </div>

                {{-- Destination avec autocomplétion BAN --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Destination <span class="text-gold-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <div class="w-3 h-3 rounded-full bg-red-400 ring-2 ring-red-400/30"></div>
                        </div>
                        <input type="text"
                               name="destination"
                               id="destination"
                               value="{{ old('destination') }}"
                               placeholder="Ex : Aéroport CDG Terminal 2"
                               required
                               autocomplete="off"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors">
                        {{-- Dropdown suggestions destination --}}
                        <ul id="suggestions-dest"
                            class="absolute z-50 w-full mt-1 rounded-xl overflow-hidden border border-gold-400/20 shadow-2xl hidden">
                        </ul>
                    </div>
                </div>

                {{-- Bloc résultat itinéraire --}}
                <div id="route-info" class="mb-6 rounded-xl overflow-hidden border border-white/10 hidden">

                    {{-- Chargement --}}
                    <div id="route-loading" class="hidden p-4 bg-white/5 flex items-center space-x-3">
                        <svg class="animate-spin w-5 h-5 text-gold-400 flex-shrink-0" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span class="text-sm text-gray-400">Calcul de l'itinéraire en cours…</span>
                    </div>

                    {{-- Résultat --}}
                    <div id="route-result" class="hidden">
                        <div class="px-4 py-3 bg-gold-400/5 border-b border-white/10 flex items-center space-x-2">
                            <i data-lucide="navigation" class="w-4 h-4 text-gold-400"></i>
                            <span class="text-sm font-medium text-gold-400">Itinéraire calculé</span>
                            <span class="text-xs text-gray-500 ml-auto">via OpenStreetMap</span>
                        </div>
                        <div class="p-4 grid grid-cols-2 gap-4 bg-white/5">
                            <div class="text-center">
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Distance routière</p>
                                <p class="font-serif font-bold text-white text-lg" id="result-distance">—</p>
                            </div>
                            <div class="text-center border-l border-white/10">
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Durée estimée</p>
                                <p class="font-serif font-bold text-white text-lg" id="result-duration">—</p>
                            </div>
                        </div>
                    </div>

                    {{-- Erreur --}}
                    <div id="route-error" class="hidden p-4 bg-red-900/20 flex items-center space-x-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-400 flex-shrink-0"></i>
                        <span class="text-sm text-red-300" id="route-error-msg"></span>
                    </div>
                </div>

                {{-- Montant estimé (tarif distance uniquement) --}}
                @if($availability->tarif_type === 'distance')
                    <div id="montant-preview"
                         class="mb-6 p-4 rounded-xl bg-gold-400/5 border border-gold-400/20 hidden">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-gray-400">Montant estimé</span>
                            <span class="font-serif text-2xl font-bold text-gold-400" id="montant-value">—</span>
                        </div>
                        <p class="text-xs text-gray-500">
                            Calculé automatiquement · Montant définitif confirmé par le chauffeur
                        </p>
                    </div>
                @endif

                {{-- Montant fixe (tarif horaire / fixe) --}}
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
                        id="submit-btn"
                        @if($availability->tarif_type === 'distance') disabled @endif
                        class="w-full py-4 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-bold text-lg rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105 flex items-center justify-center space-x-3 disabled:opacity-40 disabled:cursor-not-allowed disabled:transform-none disabled:hover:from-gold-500 disabled:hover:to-gold-600">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                    <span id="submit-label">
                        @if($availability->tarif_type === 'distance')
                            Renseignez les adresses pour continuer
                        @else
                            Procéder au paiement
                        @endif
                    </span>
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
<script>
// ═══════════════════════════════════════════════════════════════
// CONFIGURATION
// ═══════════════════════════════════════════════════════════════
const BAN_URL = 'https://api-adresse.data.gouv.fr/search/';

const isTarifDistance = {{ $availability->tarif_type === 'distance' ? 'true' : 'false' }};
const tarifParKm      = {{ (float) $availability->tarif_valeur }};

// ── Références DOM ────────────────────────────────────────────
const inputDepart    = document.getElementById('lieu_depart');
const inputDest      = document.getElementById('destination');
const suggestDepart  = document.getElementById('suggestions-depart');
const suggestDest    = document.getElementById('suggestions-dest');
const distHidden     = document.getElementById('distance_km_hidden');
const departLat      = document.getElementById('depart_lat');
const departLon      = document.getElementById('depart_lon');
const destLat        = document.getElementById('dest_lat');
const destLon        = document.getElementById('dest_lon');
const routeInfo      = document.getElementById('route-info');
const routeLoading   = document.getElementById('route-loading');
const routeResult    = document.getElementById('route-result');
const routeError     = document.getElementById('route-error');
const routeErrorMsg  = document.getElementById('route-error-msg');
const resultDistance = document.getElementById('result-distance');
const resultDuration = document.getElementById('result-duration');
const submitBtn      = document.getElementById('submit-btn');
const submitLabel    = document.getElementById('submit-label');

@if($availability->tarif_type === 'distance')
const montantPreview = document.getElementById('montant-preview');
const montantValue   = document.getElementById('montant-value');
@endif

// Coordonnées sélectionnées
let coords = { depart: null, dest: null };

// ═══════════════════════════════════════════════════════════════
// AUTOCOMPLÉTION — API Adresse BAN (inchangée)
// ═══════════════════════════════════════════════════════════════
function setupAutocomplete(input, suggestionsList, coordKey) {
    let timer;

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();

        if (q.length < 3) {
            hideSuggestions(suggestionsList);
            coords[coordKey] = null;
            resetRoute();
            return;
        }

        timer = setTimeout(async () => {
            try {
                const params = new URLSearchParams({ q, limit: 6, autocomplete: 1 });
                const res    = await fetch(`${BAN_URL}?${params}`);
                const data   = await res.json();
                renderSuggestions(data.features, input, suggestionsList, coordKey);
            } catch {
                hideSuggestions(suggestionsList);
            }
        }, 280);
    });

    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !suggestionsList.contains(e.target)) {
            hideSuggestions(suggestionsList);
        }
    });

    input.addEventListener('keydown', (e) => {
        const items  = suggestionsList.querySelectorAll('li');
        const active = suggestionsList.querySelector('li.active');
        if (!items.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const next = active ? active.nextElementSibling || items[0] : items[0];
            active?.classList.remove('active');
            next.classList.add('active');
            next.scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            const prev = active
                ? active.previousElementSibling || items[items.length - 1]
                : items[items.length - 1];
            active?.classList.remove('active');
            prev.classList.add('active');
            prev.scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && active) {
            e.preventDefault();
            active.click();
        } else if (e.key === 'Escape') {
            hideSuggestions(suggestionsList);
        }
    });
}

function renderSuggestions(features, input, list, coordKey) {
    list.innerHTML = '';

    if (!features || features.length === 0) {
        hideSuggestions(list);
        return;
    }

    features.forEach(feature => {
        const label      = feature.properties.label;
        const [lon, lat] = feature.geometry.coordinates;
        const type       = feature.properties.type;
        const icon       = type === 'municipality' ? '🏙️' : type === 'street' ? '🛣️' : '📍';

        const li = document.createElement('li');
        li.className = 'suggestion-item';
        li.innerHTML = `<span class="suggestion-icon">${icon}</span>
                        <span class="suggestion-label">${label}</span>`;

        li.addEventListener('click', () => {
            input.value      = label;
            coords[coordKey] = { lat, lon };

            if (coordKey === 'depart') {
                departLat.value = lat;
                departLon.value = lon;
            } else {
                destLat.value = lat;
                destLon.value = lon;
            }

            hideSuggestions(list);
            tryCalculateRoute();
        });

        list.appendChild(li);
    });

    list.classList.remove('hidden');
}

function hideSuggestions(list) {
    list.classList.add('hidden');
    list.innerHTML = '';
}

// ═══════════════════════════════════════════════════════════════
// CALCUL ITINÉRAIRE — Proxy Laravel → OpenRouteService
// ═══════════════════════════════════════════════════════════════
async function tryCalculateRoute() {
    if (!coords.depart || !coords.dest) return;

    // Affichage état chargement
    routeInfo.classList.remove('hidden');
    routeLoading.classList.remove('hidden');
    routeResult.classList.add('hidden');
    routeError.classList.add('hidden');

    @if($availability->tarif_type === 'distance')
    montantPreview.classList.add('hidden');
    @endif

    if (isTarifDistance) {
        submitBtn.disabled      = true;
        submitLabel.textContent = 'Calcul en cours…';
    }

    try {
        // ── Appel du proxy Laravel (la clé ORS reste côté serveur) ──
        const res = await fetch('{{ route('api.itineraire') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                depart_lon: coords.depart.lon,
                depart_lat: coords.depart.lat,
                dest_lon:   coords.dest.lon,
                dest_lat:   coords.dest.lat,
            }),
        });

        const data = await res.json();

        if (!res.ok || data.error) {
            const msg = data.error || 'Impossible de calculer l\'itinéraire. Vérifiez les adresses.';
            showRouteError(msg);
            return;
        }

        // ── Le proxy renvoie directement distance_km et duration_sec ──
        const distKm    = data.distance_km;
        const totalMin  = Math.round(data.duration_sec / 60);
        const heures    = Math.floor(totalMin / 60);
        const minutes   = totalMin % 60;

        const distLabel = distKm >= 1
            ? `${distKm.toLocaleString('fr-FR')} km`
            : `${Math.round(distKm * 1000)} m`;

        const durationLabel = heures > 0
            ? (minutes > 0 ? `${heures}h ${minutes}min` : `${heures}h`)
            : `${minutes} min`;

        // ── Remplir les champs et afficher le résultat ───────────────
        distHidden.value           = distKm;
        resultDistance.textContent = distLabel;
        resultDuration.textContent = durationLabel;

        routeLoading.classList.add('hidden');
        routeResult.classList.remove('hidden');

        // ── Montant estimé si tarif à la distance ────────────────────
        @if($availability->tarif_type === 'distance')
        const montant = (distKm * tarifParKm).toFixed(2);
        montantValue.textContent = parseFloat(montant).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }) + ' €';
        montantPreview.classList.remove('hidden');
        @endif

        // ── Activer le bouton submit ──────────────────────────────────
        if (isTarifDistance) {
            submitBtn.disabled      = false;
            submitLabel.textContent = 'Procéder au paiement';
        }

    } catch (err) {
        console.error('Erreur itinéraire :', err);
        showRouteError('Erreur réseau. Vérifiez votre connexion et réessayez.');
    }
}

// ═══════════════════════════════════════════════════════════════
// UTILITAIRES
// ═══════════════════════════════════════════════════════════════
function showRouteError(msg) {
    routeLoading.classList.add('hidden');
    routeError.classList.remove('hidden');
    routeErrorMsg.textContent = msg;
    distHidden.value          = '';

    if (isTarifDistance) {
        submitBtn.disabled      = true;
        submitLabel.textContent = 'Renseignez les adresses pour continuer';
    }

    @if($availability->tarif_type === 'distance')
    montantPreview.classList.add('hidden');
    @endif
}

function resetRoute() {
    routeInfo.classList.add('hidden');
    routeResult.classList.add('hidden');
    routeError.classList.add('hidden');
    distHidden.value = '';

    @if($availability->tarif_type === 'distance')
    montantPreview.classList.add('hidden');
    @endif

    if (isTarifDistance) {
        submitBtn.disabled      = true;
        submitLabel.textContent = 'Renseignez les adresses pour continuer';
    }
}

// ── Lancement
setupAutocomplete(inputDepart, suggestDepart, 'depart');
setupAutocomplete(inputDest,   suggestDest,   'dest');
</script>
@endpush

@push('styles')
{{-- Styles dropdown suggestions --}}
<style>
    #suggestions-depart,
    #suggestions-dest {
        background: #16213e;
        max-height: 280px;
        overflow-y: auto;
    }

    .suggestion-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        color: #d1d5db;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        cursor: pointer;
        font-size: 13px;
        transition: background 0.15s;
    }

    .suggestion-item:last-child { border-bottom: none; }

    .suggestion-item:hover,
    .suggestion-item.active {
        background: rgba(212, 175, 55, 0.12);
        color: #fff;
    }

    .suggestion-icon { font-size: 15px; flex-shrink: 0; }

    .suggestion-label { line-height: 1.3; }

    /* Scrollbar stylisée */
    #suggestions-depart::-webkit-scrollbar,
    #suggestions-dest::-webkit-scrollbar   { width: 4px; }
    #suggestions-depart::-webkit-scrollbar-track,
    #suggestions-dest::-webkit-scrollbar-track { background: transparent; }
    #suggestions-depart::-webkit-scrollbar-thumb,
    #suggestions-dest::-webkit-scrollbar-thumb  {
        background: rgba(212, 175, 55, 0.3);
        border-radius: 2px;
    }
</style>
@endpush