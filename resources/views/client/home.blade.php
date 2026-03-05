@extends('layouts.client')

@section('title', $driver->nom . ' — Chauffeur Privé Premium')

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 gradient-overlay"></div>
        <div class="absolute inset-0 hero-pattern"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">

            {{-- Texte --}}
            <div class="text-center lg:text-left reveal active">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-white/5 border border-gold-400/30 mb-6">
                    <i data-lucide="shield-check" class="w-4 h-4 text-gold-400"></i>
                    <span class="text-sm text-gold-400 uppercase tracking-wider">Chauffeur Privé Certifié</span>
                </div>

                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
                    <span class="gold-gradient-text">{{ $driver->nom }}</span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-300 mb-4 font-light">Chauffeur Privé</p>
                <p class="text-lg text-gold-400 mb-8 tracking-wide">Ponctualité · Confort · Sécurité</p>

                <p class="text-gray-400 mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                    {{ Str::limit($driver->description, 200) }}
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('reservation.index') }}"
                       class="group px-8 py-4 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-semibold rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105 flex items-center justify-center space-x-2">
                        <span>Réserver maintenant</span>
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#about"
                       class="px-8 py-4 border border-white/20 text-white rounded-full hover:bg-white/5 transition-all flex items-center justify-center">
                        En savoir plus
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex justify-center lg:justify-start space-x-8 mt-12 pt-8 border-t border-white/10">
                    <div class="text-center">
                        <p class="text-3xl font-serif font-bold text-gold-400">{{ $driver->experience }}</p>
                        <p class="text-sm text-gray-400 uppercase tracking-wider">d'expérience</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-serif font-bold text-gold-400">100%</p>
                        <p class="text-sm text-gray-400 uppercase tracking-wider">Clients satisfaits</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-serif font-bold text-gold-400">5★</p>
                        <p class="text-sm text-gray-400 uppercase tracking-wider">Évaluation</p>
                    </div>
                </div>
            </div>

            {{-- Photo --}}
            <div class="relative reveal active">
                <div class="relative mx-auto w-80 h-80 md:w-96 md:h-96">
                    <div class="absolute inset-0 rounded-full border-2 border-gold-400/20 animate-pulse"></div>
                    <div class="absolute inset-4 rounded-full border border-gold-400/30"></div>
                    <div class="absolute inset-8 rounded-full overflow-hidden border-4 border-gold-400/50 shadow-2xl shadow-gold-400/20">
                        @if($driver->photo)
                            <img src="{{ asset('storage/' . $driver->photo) }}"
                                 alt="{{ $driver->nom }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-navy-800 flex items-center justify-center">
                                <i data-lucide="user" class="w-24 h-24 text-gold-400/50"></i>
                            </div>
                        @endif
                    </div>
                    <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 px-6 py-3 bg-navy-800 rounded-full border border-gold-400/30 shadow-xl flex items-center space-x-2 whitespace-nowrap">
                        <i data-lucide="star" class="w-5 h-5 text-gold-400 fill-gold-400"></i>
                        <span class="text-sm font-semibold">5.0 Évaluation clients</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i data-lucide="chevron-down" class="w-6 h-6 text-gold-400"></i>
    </div>
</section>

{{-- About --}}
<section id="about" class="py-24 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-400/10 border border-gold-400/20 mb-6">
                    <i data-lucide="user" class="w-4 h-4 text-gold-400"></i>
                    <span class="text-sm text-gold-400 uppercase tracking-wider">À propos</span>
                </div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold mb-6">
                    Votre chauffeur de <span class="gold-gradient-text">confiance</span>
                </h2>
                <p class="text-gray-400 leading-relaxed mb-6">{{ $driver->description }}</p>
                <div class="grid sm:grid-cols-2 gap-4 mt-8">
                    <div class="flex items-center space-x-3 p-4 rounded-xl bg-white/5 border border-white/10">
                        <i data-lucide="car" class="w-5 h-5 text-gold-400"></i>
                        <div>
                            <p class="text-xs text-gray-400 uppercase">Véhicule</p>
                            <p class="font-semibold">{{ $driver->vehicule }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 p-4 rounded-xl bg-white/5 border border-white/10">
                        <i data-lucide="euro" class="w-5 h-5 text-gold-400"></i>
                        <div>
                            <p class="text-xs text-gray-400 uppercase">Tarifs</p>
                            <p class="font-semibold">{{ $driver->tarif }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 p-4 rounded-xl bg-white/5 border border-white/10">
                        <i data-lucide="map-pin" class="w-5 h-5 text-gold-400"></i>
                        <div>
                            <p class="text-xs text-gray-400 uppercase">Zones</p>
                            <p class="font-semibold">{{ $driver->zones }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 p-4 rounded-xl bg-white/5 border border-white/10">
                        <i data-lucide="award" class="w-5 h-5 text-gold-400"></i>
                        <div>
                            <p class="text-xs text-gray-400 uppercase">Expérience</p>
                            <p class="font-semibold">{{ $driver->experience }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="reveal">
                <div class="p-8 rounded-2xl bg-white/5 border border-white/10 text-center">
                    <i data-lucide="car" class="w-16 h-16 text-gold-400 mx-auto mb-4"></i>
                    <h3 class="font-serif text-2xl font-bold mb-2">{{ $driver->vehicule }}</h3>
                    <p class="text-gray-400">Véhicule de prestige, entretenu et désinfecté avant chaque trajet.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Zones --}}
<section id="zones" class="py-24 bg-navy-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-400/10 border border-gold-400/20 mb-6">
                <i data-lucide="map" class="w-4 h-4 text-gold-400"></i>
                <span class="text-sm text-gold-400 uppercase tracking-wider">Zones Desservies</span>
            </div>
            <h2 class="font-serif text-4xl md:text-5xl font-bold mb-4">
                Où puis-je vous <span class="gold-gradient-text">conduire</span> ?
            </h2>
            <p class="text-gray-400 max-w-xl mx-auto">{{ $driver->zones }}</p>
        </div>
    </div>
</section>

{{-- Tarifs --}}
<section id="tarifs" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-400/10 border border-gold-400/20 mb-6">
                <i data-lucide="euro" class="w-4 h-4 text-gold-400"></i>
                <span class="text-sm text-gold-400 uppercase tracking-wider">Tarification</span>
            </div>
            <h2 class="font-serif text-4xl md:text-5xl font-bold mb-4">
                Des tarifs <span class="gold-gradient-text">transparents</span>
            </h2>
            <p class="text-gray-400">{{ $driver->tarif }}</p>
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('reservation.index') }}"
               class="inline-flex items-center space-x-2 px-10 py-5 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-bold text-lg rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105">
                <i data-lucide="calendar" class="w-6 h-6"></i>
                <span>Voir les créneaux disponibles</span>
            </a>
        </div>
    </div>
</section>

{{-- ===== CONTACT ===== --}}
<section id="contact" class="py-24 bg-navy-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- En-tête --}}
        <div class="text-center mb-16 reveal">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-400/10 border border-gold-400/20 mb-6">
                <i data-lucide="message-circle" class="w-4 h-4 text-gold-400"></i>
                <span class="text-sm text-gold-400 uppercase tracking-wider">Contact</span>
            </div>
            <h2 class="font-serif text-4xl md:text-5xl font-bold mb-4">
                Prenons <span class="gold-gradient-text">contact</span>
            </h2>
            <p class="text-gray-400 max-w-xl mx-auto">
                Une question, une demande sur-mesure ? Contactez-moi directement par téléphone ou par e-mail, je vous réponds dans les plus brefs délais.
            </p>
        </div>

        {{-- Cartes de contact --}}
        <div class="grid sm:grid-cols-2 gap-6 max-w-2xl mx-auto reveal">

            {{-- Téléphone --}}
            <a href="tel:{{ $driver->telephone ?? '+33600000000' }}"
               class="group flex flex-col items-center gap-4 p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-gold-400/40 hover:bg-gold-400/5 transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-gold-400/10 border border-gold-400/20 flex items-center justify-center group-hover:bg-gold-400/20 transition-colors">
                    <i data-lucide="phone" class="w-6 h-6 text-gold-400"></i>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Téléphone</p>
                    <p class="font-semibold text-white group-hover:text-gold-400 transition-colors">
                        {{ $driver->telephone ?? '+33 6 00 00 00 00' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Disponible 7j/7</p>
                </div>
            </a>

            {{-- Email —  mailto: ouvre le client mail (Gmail, Apple Mail, Outlook…) --}}
            <a href="mailto:{{ $driver->email ?? 'contact@chauffeur-prive.fr' }}?subject=Demande%20de%20renseignement%20-%20{{ urlencode($driver->nom) }}"
               class="group flex flex-col items-center gap-4 p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-gold-400/40 hover:bg-gold-400/5 transition-all duration-300">
                <div class="w-14 h-14 rounded-full bg-gold-400/10 border border-gold-400/20 flex items-center justify-center group-hover:bg-gold-400/20 transition-colors">
                    <i data-lucide="mail" class="w-6 h-6 text-gold-400"></i>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">E-mail</p>
                    <p class="font-semibold text-white group-hover:text-gold-400 transition-colors break-all">
                        {{ $driver->email ?? 'contact@chauffeur-prive.fr' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Réponse sous 24 h</p>
                </div>
            </a>

        </div>

        {{-- CTA secondaire --}}
        <div class="text-center mt-12 reveal">
            <a href="{{ route('reservation.index') }}"
               class="inline-flex items-center space-x-2 px-8 py-4 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-semibold rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
                <span>Réserver directement en ligne</span>
            </a>
        </div>

    </div>
</section>

@endsection