@extends('layouts.admin')

@section('title', 'Profil chauffeur')
@section('page-title', 'Profil chauffeur')
@section('page-subtitle', 'Informations affichées sur la page publique')

@section('content')

<div class="max-w-3xl space-y-5">

    {{-- FIL D'ARIANE --}}
    <nav class="flex items-center space-x-2 text-sm text-gray-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#e8b84b] transition">Tableau de bord</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-medium">Profil chauffeur</span>
    </nav>

    {{-- MESSAGES FLASH --}}
    @if(session('success'))
        <div class="px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center space-x-2">
            <i class="fas fa-check-circle flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center space-x-2">
            <i class="fas fa-exclamation-circle flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ERREURS DE VALIDATION --}}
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

    {{-- INFO si profil pas encore créé --}}
    @if(!$driver)
        <div class="flex items-start space-x-3 px-4 py-3.5 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-700">
            <i class="fas fa-info-circle mt-0.5 flex-shrink-0"></i>
            <p>Aucun profil chauffeur n'existe encore. Remplissez le formulaire ci-dessous pour le créer.</p>
        </div>
    @endif

    {{-- FORMULAIRE --}}
    <form method="POST"
          action="{{ route('admin.driver.update') }}"
          enctype="multipart/form-data"
          id="driverForm">
        @csrf
        @method('PUT')

        {{-- ── BLOC 1 : PHOTO ────────────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-camera text-[#e8b84b] text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Photo de profil</h2>
            </div>

            <div class="p-6">
                <div class="flex items-center space-x-6">

                    {{-- Aperçu photo --}}
                    <div class="flex-shrink-0">
                        <div id="photoPreview"
                             class="w-24 h-24 rounded-2xl bg-gray-100 border-2 border-gray-200 overflow-hidden flex items-center justify-center">
                            @if($driver && $driver->photo)
                                <img src="{{ Storage::url($driver->photo) }}"
                                     alt="Photo chauffeur"
                                     class="w-full h-full object-cover"
                                     id="previewImg">
                            @else
                                <i class="fas fa-user text-gray-300 text-3xl" id="previewIcon"></i>
                                <img src="" alt="" class="w-full h-full object-cover hidden" id="previewImg">
                            @endif
                        </div>
                    </div>

                    {{-- Upload --}}
                    <div class="flex-1">
                        <label for="photo"
                               class="inline-flex items-center space-x-2 px-4 py-2.5 border border-gray-300 rounded-xl text-sm text-gray-700 hover:bg-gray-50 cursor-pointer transition">
                            <i class="fas fa-upload text-gray-400"></i>
                            <span>Choisir une photo</span>
                        </label>
                        <input type="file"
                               id="photo"
                               name="photo"
                               accept="image/jpg,image/jpeg,image/png,image/webp"
                               class="hidden"
                               onchange="previewPhoto(this)">
                        <p class="mt-2 text-xs text-gray-400">JPG, PNG ou WebP — max 2 Mo</p>

                        @if($driver && $driver->photo)
                            <label class="inline-flex items-center space-x-2 mt-2 cursor-pointer">
                                <input type="checkbox" name="remove_photo" value="1"
                                       class="h-4 w-4 text-red-500 border-gray-300 rounded focus:ring-red-400">
                                <span class="text-xs text-red-500">Supprimer la photo actuelle</span>
                            </label>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- ── BLOC 2 : INFORMATIONS PERSONNELLES ─────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-id-card text-blue-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Informations personnelles</h2>
            </div>

            <div class="p-6 space-y-5">

                {{-- Nom --}}
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400 text-sm"></i>
                        </span>
                        <input type="text"
                               id="nom"
                               name="nom"
                               value="{{ old('nom', $driver->nom ?? '') }}"
                               placeholder="Ex : Jean-Pierre Martin"
                               class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                      {{ $errors->has('nom') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                    </div>
                    @error('nom')
                        <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Expérience --}}
                <div>
                    <label for="experience" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Expérience professionnelle
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-briefcase text-gray-400 text-sm"></i>
                        </span>
                        <input type="text"
                               id="experience"
                               name="experience"
                               value="{{ old('experience', $driver->experience ?? '') }}"
                               placeholder="Ex : 10 ans d'expérience"
                               class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                    </div>
                </div>

                {{-- Présentation --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Présentation / Biographie
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              maxlength="2000"
                              placeholder="Présentez-vous : votre parcours, votre façon de travailler, ce qui vous distingue…"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition resize-none"
                    >{{ old('description', $driver->description ?? '') }}</textarea>
                    <p class="mt-1.5 text-xs text-gray-400 text-right">
                        <span id="descCount">{{ strlen($driver->description ?? '') }}</span>/2000
                    </p>
                </div>

            </div>
        </div>

        {{-- ── BLOC 3 : VÉHICULE & ZONES ──────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-car text-green-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Véhicule & Zones</h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Véhicule --}}
                    <div>
                        <label for="vehicule" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Véhicule utilisé
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-car-side text-gray-400 text-sm"></i>
                            </span>
                            <input type="text"
                                   id="vehicule"
                                   name="vehicule"
                                   value="{{ old('vehicule', $driver->vehicule ?? '') }}"
                                   placeholder="Ex : Mercedes Classe E"
                                   class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                        </div>
                    </div>

                    {{-- Tarif --}}
                    <div>
                        <label for="tarif" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tarification
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-euro-sign text-gray-400 text-sm"></i>
                            </span>
                            <input type="text"
                                   id="tarif"
                                   name="tarif"
                                   value="{{ old('tarif', $driver->tarif ?? '') }}"
                                   placeholder="Ex : 1€/km ou 100€ forfait journée"
                                   class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                        </div>
                    </div>

                </div>

                {{-- Zones desservies --}}
                <div>
                    <label for="zones" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Zones desservies
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fas fa-map-marker-alt text-gray-400 text-sm"></i>
                        </span>
                        <input type="text"
                               id="zones"
                               name="zones"
                               value="{{ old('zones', $driver->zones ?? '') }}"
                               placeholder="Ex : Île-de-France, aéroports CDG et Orly"
                               class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
                    </div>
                </div>

            </div>
        </div>

        {{-- ── BLOC 4 : CONTACT ────────────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-address-book text-orange-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Coordonnées de contact</h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Téléphone --}}
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Numéro de téléphone
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400 text-sm"></i>
                            </span>
                            <input type="text"
                                   id="telephone"
                                   name="telephone"
                                   value="{{ old('telephone', $driver->telephone ?? '') }}"
                                   placeholder="Ex : +33 6 12 34 56 78"
                                   class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                          {{ $errors->has('telephone') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                        </div>
                        @error('telephone')
                            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-gray-400">Affiché dans le footer et la section Contact du site.</p>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Adresse e-mail de contact
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $driver->email ?? '') }}"
                                   placeholder="Ex : contact@monservice.fr"
                                   class="pl-10 block w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition
                                          {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-gray-400">Un clic sur cet email ouvrira le client mail de l'utilisateur.</p>
                    </div>

                </div>

            </div>
        </div>

        {{-- ── APERÇU CARTE PUBLIQUE ───────────────────────────────── --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">

            <div class="px-6 py-4 border-b border-gray-100 flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-eye text-purple-500 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Aperçu de la carte publique</h2>
            </div>

            <div class="p-6">
                <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl border border-gray-100">

                    <div class="w-16 h-16 rounded-xl bg-gray-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                        @if($driver && $driver->photo)
                            <img src="{{ Storage::url($driver->photo) }}" alt="" class="w-full h-full object-cover" id="cardPhoto">
                        @else
                            <i class="fas fa-user text-gray-400 text-xl" id="cardPhotoIcon"></i>
                            <img src="" alt="" class="w-full h-full object-cover hidden" id="cardPhoto">
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 text-sm" id="cardNom">
                            {{ $driver->nom ?? 'Nom du chauffeur' }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5" id="cardExperience">
                            {{ $driver->experience ?? 'Expérience non renseignée' }}
                        </p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="inline-flex items-center gap-1 text-xs bg-white border border-gray-200 rounded-lg px-2 py-1 text-gray-600" id="cardVehicule">
                                <i class="fas fa-car text-gray-400"></i>
                                {{ $driver->vehicule ?? 'Véhicule non renseigné' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs bg-white border border-gray-200 rounded-lg px-2 py-1 text-gray-600" id="cardZones">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                {{ $driver->zones ?? 'Zones non renseignées' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs bg-[#e8b84b]/10 border border-[#e8b84b]/30 rounded-lg px-2 py-1 text-gray-700 font-medium" id="cardTarif">
                                <i class="fas fa-euro-sign text-[#e8b84b]"></i>
                                {{ $driver->tarif ?? 'Tarif non renseigné' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs bg-white border border-gray-200 rounded-lg px-2 py-1 text-gray-600" id="cardTelephone">
                                <i class="fas fa-phone text-gray-400"></i>
                                {{ $driver->telephone ?? 'Téléphone non renseigné' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs bg-white border border-gray-200 rounded-lg px-2 py-1 text-gray-600" id="cardEmail">
                                <i class="fas fa-envelope text-gray-400"></i>
                                {{ $driver->email ?? 'Email non renseigné' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── BOUTONS D'ACTION ────────────────────────────────────── --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center space-x-2 px-5 py-2.5 border border-gray-300 rounded-xl text-sm text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Retour</span>
            </a>

            <button type="submit"
                    class="flex items-center space-x-2 px-6 py-2.5 bg-[#1a1a2e] text-white rounded-xl text-sm font-semibold hover:bg-[#2d2d4e] transition shadow-sm">
                <i class="fas fa-save"></i>
                <span>Enregistrer le profil</span>
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    // ── APERÇU PHOTO EN TEMPS RÉEL ───────────────────────────────
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img      = document.getElementById('previewImg');
                const icon     = document.getElementById('previewIcon');
                const cardImg  = document.getElementById('cardPhoto');
                const cardIcon = document.getElementById('cardPhotoIcon');

                img.src = e.target.result;
                img.classList.remove('hidden');
                if (icon) icon.classList.add('hidden');

                if (cardImg) { cardImg.src = e.target.result; cardImg.classList.remove('hidden'); }
                if (cardIcon) cardIcon.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ── MISE À JOUR APERÇU EN TEMPS RÉEL ────────────────────────
    function bindLivePreview(inputId, targetId, fallback) {
        const input  = document.getElementById(inputId);
        const target = document.getElementById(targetId);
        if (!input || !target) return;
        input.addEventListener('input', () => {
            target.textContent = input.value.trim() || fallback;
        });
    }

    bindLivePreview('nom',        'cardNom',        'Nom du chauffeur');
    bindLivePreview('experience', 'cardExperience', 'Expérience non renseignée');
    bindLivePreview('vehicule',   'cardVehicule',   'Véhicule non renseigné');
    bindLivePreview('zones',      'cardZones',      'Zones non renseignées');
    bindLivePreview('tarif',      'cardTarif',      'Tarif non renseigné');
    bindLivePreview('telephone',  'cardTelephone',  'Téléphone non renseigné');
    bindLivePreview('email',      'cardEmail',      'Email non renseigné');

    // ── COMPTEUR DESCRIPTION ─────────────────────────────────────
    const desc      = document.getElementById('description');
    const descCount = document.getElementById('descCount');
    desc?.addEventListener('input', () => {
        descCount.textContent = desc.value.length;
    });
</script>
@endpush