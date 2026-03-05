@extends('layouts.admin')

@section('title', isset($availability) ? 'Modifier le créneau' : 'Nouveau créneau')
@section('page-title', isset($availability) ? 'Modifier le créneau' : 'Nouveau créneau')
@section('page-subtitle', isset($availability) ? 'Modifiez les informations du créneau existant' : 'Ajoutez un nouveau créneau de disponibilité')

@section('content')

<div class="max-w-2xl space-y-5">

    {{-- ============================================================
         FIL D'ARIANE
         ============================================================ --}}
    <nav class="flex items-center space-x-2 text-sm text-gray-400">
        <a href="{{ route('admin.availabilities.index') }}"
           class="hover:text-[#e8b84b] transition">Disponibilités</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-medium">
            {{ isset($availability) ? 'Modifier le créneau #' . $availability->id : 'Nouveau créneau' }}
        </span>
    </nav>

    {{-- ============================================================
         MESSAGES FLASH
         ============================================================ --}}
    @if(session('error'))
        <div class="flex items-center space-x-3 px-4 py-3.5 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            <i class="fas fa-exclamation-circle flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ============================================================
         ERREURS DE VALIDATION
         ============================================================ --}}
    @if($errors->any())
        <div class="flex items-start space-x-3 px-4 py-3.5 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            <i class="fas fa-exclamation-circle text-red-400 mt-0.5 flex-shrink-0"></i>
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ============================================================
         FORMULAIRE PRINCIPAL
         ============================================================ --}}
    <form method="POST"
          action="{{ isset($availability)
              ? route('admin.availabilities.update', $availability)
              : route('admin.availabilities.store') }}"
          id="availabilityForm">
        @csrf
        @if(isset($availability))
            @method('PUT')
        @endif

        {{-- ── BLOC 1 : DATE & HEURES ─────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calendar-alt text-[#e8b84b] text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Date et horaires</h2>
            </div>

            <div class="p-6 space-y-5">

                {{-- Date --}}
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Date du créneau <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400 text-sm"></i>
                        </span>
                        <input type="date"
                               id="date"
                               name="date"
                               value="{{ isset($availability)
                                ? \Carbon\Carbon::parse($availability->date)->format('Y-m-d')
                                : old('date', $defaultDate ?? '') }}"
                               min="{{ date('Y-m-d') }}"
                               class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                      {{ $errors->has('date') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                    </div>
                    @error('date')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center space-x-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Heures début / fin --}}
                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Heure de début <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400 text-sm"></i>
                            </span>
                            <input type="time"
                                   id="start_time"
                                   name="start_time"
                                   value="{{ isset($availability) ? \Carbon\Carbon::parse($availability->start_time)->format('H:i') : old('start_time') }}"
                                   class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                          {{ $errors->has('start_time') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                        </div>
                        @error('start_time')
                            <p class="mt-1.5 text-xs text-red-500 flex items-center space-x-1">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Heure de fin <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400 text-sm"></i>
                            </span>
                            <input type="time"
                                   id="end_time"
                                   name="end_time"
                                   value="{{ isset($availability) ? \Carbon\Carbon::parse($availability->end_time)->format('H:i') : old('end_time') }}"
                                   class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                          {{ $errors->has('end_time') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                        </div>
                        @error('end_time')
                            <p class="mt-1.5 text-xs text-red-500 flex items-center space-x-1">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                </div>

                {{-- Aperçu durée calculée dynamiquement --}}
                <div id="durationPreview"
                     class="hidden items-center space-x-2 px-4 py-3 bg-[#e8b84b]/10 border border-[#e8b84b]/30 rounded-xl text-sm text-gray-700">
                    <i class="fas fa-hourglass-half text-[#e8b84b]"></i>
                    <span>Durée du créneau : <span id="durationText" class="font-semibold text-gray-900"></span></span>
                </div>

            </div>
        </div>

        {{-- ── BLOC 2 : STATUT (mode édition uniquement) ───────────── --}}
        @if(isset($availability))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-toggle-on text-blue-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Statut du créneau</h2>
            </div>

            <div class="p-6">

                @if($availability->status === 'reserved')
                    <div class="flex items-start space-x-3 px-4 py-3.5 bg-orange-50 border border-orange-200 rounded-xl text-sm text-orange-700">
                        <i class="fas fa-lock mt-0.5 flex-shrink-0"></i>
                        <p>Ce créneau est <strong>réservé</strong> et ne peut pas être modifié manuellement.
                           Pour le libérer, annulez la réservation associée.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3">

                        <label id="card-available"
                               class="relative flex items-center space-x-3 p-4 border-2 rounded-xl cursor-pointer transition
                                      {{ old('status', $availability->status) === 'available' ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}">
                            <input type="radio"
                                   name="status"
                                   value="available"
                                   class="sr-only"
                                   {{ old('status', $availability->status) === 'available' ? 'checked' : '' }}
                                   onchange="updateStatusCard(this)">
                            <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Disponible</p>
                                <p class="text-xs text-gray-400">Visible et réservable</p>
                            </div>
                        </label>

                        <label id="card-blocked"
                               class="relative flex items-center space-x-3 p-4 border-2 rounded-xl cursor-pointer transition
                                      {{ old('status', $availability->status) === 'blocked' ? 'border-gray-500 bg-gray-50' : 'border-gray-200 hover:border-gray-300' }}">
                            <input type="radio"
                                   name="status"
                                   value="blocked"
                                   class="sr-only"
                                   {{ old('status', $availability->status) === 'blocked' ? 'checked' : '' }}
                                   onchange="updateStatusCard(this)">
                            <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-ban text-gray-500"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Bloqué</p>
                                <p class="text-xs text-gray-400">Non réservable</p>
                            </div>
                        </label>

                    </div>
                @endif

            </div>
        </div>
        @endif

        {{-- ── BLOC 3 : NOTE INTERNE ───────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-sticky-note text-purple-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">
                    Note interne
                    <span class="ml-1.5 text-xs font-normal text-gray-400">(optionnel)</span>
                </h2>
            </div>

            <div class="p-6">
                <textarea id="note"
                          name="note"
                          rows="3"
                          maxlength="500"
                          placeholder="Ex : Disponible uniquement en Île-de-France ce jour-là, pas de longue distance…"
                          class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition resize-none"
                >{{ isset($availability) ? $availability->note : old('note') }}</textarea>
                <p class="mt-1.5 text-xs text-gray-400 text-right">
                    <span id="noteCount">0</span>/500 caractères
                </p>
            </div>
        </div>

        {{-- ── BLOC TARIFICATION ─────────────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-euro-sign text-[#e8b84b] text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Tarification</h2>
            </div>

            <div class="p-6 space-y-5">

                {{-- Choix du type de tarif --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Méthode de facturation <span class="text-red-500">*</span>
                    </label>

                    <div class="grid grid-cols-3 gap-3">

                        {{-- Horaire --}}
                        <label id="card-horaire"
                            class="relative flex flex-col items-center text-center p-4 border-2 rounded-xl cursor-pointer transition
                                    {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'horaire' ? 'border-[#e8b84b] bg-[#e8b84b]/5' : 'border-gray-200 hover:border-gray-300' }}">
                            <input type="radio" name="tarif_type" value="horaire" class="sr-only"
                                {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'horaire' ? 'checked' : '' }}
                                onchange="updateTarifCard(this); updateTarifLabel(this)">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-2">
                                <i class="fas fa-clock text-blue-600"></i>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Par heure</p>
                            <p class="text-xs text-gray-400 mt-0.5">Prix × durée du créneau</p>
                        </label>

                        {{-- Distance (au milieu) --}}
                        <label id="card-distance"
                            class="relative flex flex-col items-center text-center p-4 border-2 rounded-xl cursor-pointer transition
                                    {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'distance' ? 'border-[#e8b84b] bg-[#e8b84b]/5' : 'border-gray-200 hover:border-gray-300' }}">
                            <input type="radio" name="tarif_type" value="distance" class="sr-only"
                                {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'distance' ? 'checked' : '' }}
                                onchange="updateTarifCard(this); updateTarifLabel(this)">
                            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mb-2">
                                <i class="fas fa-road text-purple-600"></i>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Par km</p>
                            <p class="text-xs text-gray-400 mt-0.5">Prix × distance saisie</p>
                        </label>

                        {{-- Fixe --}}
                        <label id="card-fixe"
                            class="relative flex flex-col items-center text-center p-4 border-2 rounded-xl cursor-pointer transition
                                    {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'fixe' ? 'border-[#e8b84b] bg-[#e8b84b]/5' : 'border-gray-200 hover:border-gray-300' }}">
                            <input type="radio" name="tarif_type" value="fixe" class="sr-only"
                                {{ old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'fixe' ? 'checked' : '' }}
                                onchange="updateTarifCard(this); updateTarifLabel(this)">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mb-2">
                                <i class="fas fa-tag text-green-600"></i>
                            </div>
                            <p class="text-sm font-semibold text-gray-900">Forfait fixe</p>
                            <p class="text-xs text-gray-400 mt-0.5">Montant total défini</p>
                        </label>

                    </div>
                </div>

                {{-- Valeur du tarif --}}
                <div>
                    <label for="tarif_valeur" class="block text-sm font-medium text-gray-700 mb-1.5">
                        <span id="tarif_valeur_label">
                            @if(old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'horaire')
                                Prix par heure (€)
                            @elseif(old('tarif_type', isset($availability) ? $availability->tarif_type : 'distance') === 'distance')
                                Prix par kilomètre (€)
                            @else
                                Montant forfaitaire (€)
                            @endif
                        </span>
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-euro-sign text-gray-400 text-sm"></i>
                        </span>
                        <input type="number"
                            id="tarif_valeur"
                            name="tarif_valeur"
                            value="{{ old('tarif_valeur', isset($availability) ? $availability->tarif_valeur : '1') }}"
                            min="0" step="0.01" placeholder="Ex: 90.00"
                            class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                    {{ $errors->has('tarif_valeur') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                    </div>
                    @error('tarif_valeur')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center space-x-1">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror

                    {{-- Aperçu du montant estimé (horaire uniquement, dynamique) --}}
                    <div id="tarifPreview" class="hidden mt-3 px-4 py-3 bg-[#e8b84b]/10 border border-[#e8b84b]/30 rounded-xl text-sm text-gray-700 flex items-center space-x-2">
                        <i class="fas fa-calculator text-[#e8b84b]"></i>
                        <span>Montant estimé pour ce créneau : <span id="tarifPreviewValue" class="font-semibold text-gray-900">—</span></span>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── BLOC 4 : RÉCURRENCE (création uniquement) ───────────── --}}
        @if(!isset($availability))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-redo text-indigo-500 text-sm"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-gray-800">Récurrence</h2>
                </div>

                {{-- Toggle switch --}}
                <label class="flex items-center space-x-2 cursor-pointer">
                    <span class="text-xs text-gray-500">Activer</span>
                    <div class="relative">
                        <input type="checkbox"
                               id="recurringToggle"
                               name="recurring"
                               value="1"
                               class="sr-only peer">
                        <div class="w-10 h-5 bg-gray-200 peer-checked:bg-[#e8b84b] rounded-full transition"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-5"></div>
                    </div>
                </label>
            </div>

            <div id="recurringOptions" class="hidden p-6 space-y-4">

                <p class="text-xs text-gray-500 bg-indigo-50 border border-indigo-100 rounded-lg px-3 py-2.5">
                    <i class="fas fa-info-circle text-indigo-400 mr-1.5"></i>
                    Le créneau sera créé automatiquement pour chaque jour correspondant jusqu'à la date de fin.
                </p>

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Fréquence <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="recurrence_type"
                                    class="appearance-none block w-full px-4 py-3 pr-10 border border-gray-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                                <option value="daily">Tous les jours</option>
                                <option value="weekdays">Jours ouvrables (lun–ven)</option>
                                <option value="weekly">Chaque semaine</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Date de fin <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-times text-gray-400 text-sm"></i>
                            </span>
                            <input type="date"
                                   name="recurrence_end"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                        </div>
                    </div>

                </div>
            </div>

        </div>
        @endif

        {{-- ── BOUTONS D'ACTION ─────────────────────────────────────── --}}
        <div class="flex items-center justify-between">

            <a href="{{ route('admin.availabilities.index') }}"
               class="flex items-center space-x-2 px-5 py-2.5 border border-gray-300 rounded-xl text-sm text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Annuler</span>
            </a>

            <button type="submit"
                    class="flex items-center space-x-2 px-6 py-2.5 bg-[#1a1a2e] text-white rounded-xl text-sm font-semibold hover:bg-[#2d2d4e] transition shadow-sm">
                <i class="fas fa-save"></i>
                <span>
                    {{ isset($availability) ? 'Enregistrer les modifications' : 'Créer le créneau' }}
                </span>
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    // 1. CALCUL ET APERÇU DE LA DURÉE
    const startInput = document.getElementById('start_time');
    const endInput   = document.getElementById('end_time');
    const preview    = document.getElementById('durationPreview');
    const durationTx = document.getElementById('durationText');

    function computeDuration() {
        const s = startInput.value;
        const e = endInput.value;
        if (!s || !e) { preview.classList.add('hidden'); preview.classList.remove('flex'); return; }
        const [sh, sm] = s.split(':').map(Number);
        const [eh, em] = e.split(':').map(Number);
        const totalMin = (eh * 60 + em) - (sh * 60 + sm);
        if (totalMin <= 0) { preview.classList.add('hidden'); preview.classList.remove('flex'); return; }
        const h   = Math.floor(totalMin / 60);
        const min = totalMin % 60;
        durationTx.textContent = h > 0 ? (min > 0 ? `${h}h ${min}min` : `${h}h`) : `${min}min`;
        preview.classList.remove('hidden');
        preview.classList.add('flex');
    }

    startInput?.addEventListener('change', computeDuration);
    endInput?.addEventListener('change', computeDuration);
    computeDuration();

    // 2. TOGGLE RÉCURRENCE
    const recurringToggle  = document.getElementById('recurringToggle');
    const recurringOptions = document.getElementById('recurringOptions');
    recurringToggle?.addEventListener('change', function () {
        recurringOptions.classList.toggle('hidden', !this.checked);
    });

    // 3. COMPTEUR DE CARACTÈRES
    const noteField = document.getElementById('note');
    const noteCount = document.getElementById('noteCount');
    function updateCount() {
        if (noteField && noteCount) noteCount.textContent = noteField.value.length;
    }
    noteField?.addEventListener('input', updateCount);
    updateCount();

    // 4. STYLE VISUEL DES CARTES RADIO
    function updateStatusCard(radio) {
        document.querySelectorAll('input[name="status"]').forEach(r => {
            const card = r.closest('label');
            card.classList.remove('border-green-500', 'bg-green-50', 'border-gray-500', 'bg-gray-50');
            card.classList.add('border-gray-200');
        });
        const selected = radio.closest('label');
        selected.classList.remove('border-gray-200');
        if (radio.value === 'available') {
            selected.classList.add('border-green-500', 'bg-green-50');
        } else {
            selected.classList.add('border-gray-500', 'bg-gray-50');
        }
    }

    // 5. CARTES RADIO TARIF
    function updateTarifCard(radio) {
        ['horaire', 'fixe', 'distance'].forEach(type => {
            const card = document.getElementById('card-' + type);
            card.classList.remove('border-[#e8b84b]', 'bg-[#e8b84b]/5');
            card.classList.add('border-gray-200');
        });
        const selected = radio.closest('label');
        selected.classList.remove('border-gray-200');
        selected.classList.add('border-[#e8b84b]', 'bg-[#e8b84b]/5');
    }

    // 6. LABEL DU CHAMP VALEUR + APERÇU
    function updateTarifLabel(radio) {
        const labels = {
            horaire:  'Prix par heure (€)',
            fixe:     'Montant forfaitaire (€)',
            distance: 'Prix par kilomètre (€)',
        };
        document.getElementById('tarif_valeur_label').textContent = labels[radio.value] || 'Montant (€)';
        computeTarifPreview();
    }

    // 7. APERÇU DU MONTANT ESTIMÉ (pour tarif horaire)
    function computeTarifPreview() {
        const typeRadio = document.querySelector('input[name="tarif_type"]:checked');
        const valeur    = parseFloat(document.getElementById('tarif_valeur')?.value);
        const preview   = document.getElementById('tarifPreview');
        const previewVal= document.getElementById('tarifPreviewValue');

        if (!typeRadio || !preview) return;

        if (typeRadio.value === 'horaire') {
            const s = document.getElementById('start_time')?.value;
            const e = document.getElementById('end_time')?.value;
            if (s && e && valeur > 0) {
                const [sh, sm] = s.split(':').map(Number);
                const [eh, em] = e.split(':').map(Number);
                const hours    = ((eh * 60 + em) - (sh * 60 + sm)) / 60;
                if (hours > 0) {
                    previewVal.textContent = (valeur * hours).toFixed(2) + ' €';
                    preview.classList.remove('hidden');
                    preview.classList.add('flex');
                    return;
                }
            }
        }
        preview.classList.add('hidden');
        preview.classList.remove('flex');
    }

    document.getElementById('tarif_valeur')?.addEventListener('input', computeTarifPreview);
    // Recompute quand les heures changent aussi
    startInput?.addEventListener('change', computeTarifPreview);
    endInput?.addEventListener('change', computeTarifPreview);

    // Lancer au chargement de la page
    computeTarifPreview();
</script>
@endpush