<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Chauffeur Privé Premium')</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest" defer></script>

    {{-- Vite (Tailwind + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Styles spécifiques à la page --}}
    @stack('styles')
</head>
<body class="font-sans text-gray-100 bg-navy-950 scroll-smooth">

    {{-- ===== NAVIGATION ===== --}}
    <nav class="fixed w-full z-50 transition-all duration-300" id="navbar">
        <div class="gradient-overlay backdrop-blur-md border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center">
                            <i data-lucide="crown" class="w-5 h-5 text-navy-950"></i>
                        </div>
                        <span class="font-serif text-xl font-semibold tracking-wide">
                            @isset($driver) {{ $driver->nom }} @else Chauffeur Privé @endisset
                        </span>
                    </a>

                    {{-- Navigation desktop --}}
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('home') }}#about"   class="text-gray-300 hover:text-gold-400 transition-colors text-sm uppercase tracking-wider">À propos</a>
                        <a href="{{ route('home') }}#vehicle" class="text-gray-300 hover:text-gold-400 transition-colors text-sm uppercase tracking-wider">Véhicule</a>
                        <a href="{{ route('home') }}#zones"   class="text-gray-300 hover:text-gold-400 transition-colors text-sm uppercase tracking-wider">Zones</a>
                        <a href="{{ route('home') }}#tarifs"  class="text-gray-300 hover:text-gold-400 transition-colors text-sm uppercase tracking-wider">Tarifs</a>
                        {{-- Lien Contact — ancre vers la section #contact de la page --}}
                        <a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-gold-400 transition-colors text-sm uppercase tracking-wider">Contact</a>
                        <a href="{{ route('reservation.index') }}" class="px-6 py-2.5 bg-gradient-to-r from-gold-500 to-gold-600 text-navy-950 font-semibold rounded-full hover:from-gold-400 hover:to-gold-500 transition-all transform hover:scale-105">
                            Réserver
                        </a>
                    </div>

                    {{-- Bouton menu mobile --}}
                    <button class="md:hidden text-white" id="mobile-menu-btn" aria-label="Menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div class="md:hidden hidden gradient-overlay border-b border-white/10" id="mobile-menu">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}#about"   class="block text-gray-300 hover:text-gold-400 py-2">À propos</a>
                <a href="{{ route('home') }}#vehicle" class="block text-gray-300 hover:text-gold-400 py-2">Véhicule</a>
                <a href="{{ route('home') }}#zones"   class="block text-gray-300 hover:text-gold-400 py-2">Zones</a>
                <a href="{{ route('home') }}#tarifs"  class="block text-gray-300 hover:text-gold-400 py-2">Tarifs</a>
                {{-- Lien Contact mobile --}}
                <a href="{{ route('home') }}#contact" class="block text-gray-300 hover:text-gold-400 py-2">Contact</a>
                <a href="{{ route('reservation.index') }}" class="block text-gold-400 font-semibold py-2">Réserver maintenant</a>
            </div>
        </div>
    </nav>

    {{-- ===== CONTENU PRINCIPAL ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="py-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-12">

                {{-- Branding --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center">
                            <i data-lucide="crown" class="w-5 h-5 text-navy-950"></i>
                        </div>
                        <span class="font-serif text-xl font-semibold">
                            @isset($driver) {{ $driver->nom }} @else Chauffeur Privé @endisset
                        </span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        @isset($driver) {{ Str::limit($driver->description, 100) }} @else Service de chauffeur privé premium. @endisset
                    </p>
                </div>

                {{-- Services --}}
                <div>
                    <h5 class="font-semibold mb-4 text-gold-400">Services</h5>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}#about" class="hover:text-white transition-colors">Transferts aéroport</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-white transition-colors">Déplacements professionnels</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-white transition-colors">Événements privés</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-white transition-colors">Excursions</a></li>
                    </ul>
                </div>

                {{-- Zones --}}
                <div>
                    <h5 class="font-semibold mb-4 text-gold-400">Zones</h5>
                    <p class="text-sm text-gray-400">
                        @isset($driver) {{ $driver->zones }} @else Île-de-France @endisset
                    </p>
                </div>

                {{-- Contact + Liens légaux --}}
                <div>
                    <h5 class="font-semibold mb-4 text-gold-400">Contact</h5>
                    <ul class="space-y-3 text-sm text-gray-400 mb-6">
                        {{-- Téléphone --}}
                        <li>
                            <a href="tel:{{ isset($driver) ? $driver->telephone : '+33600000000' }}"
                               class="flex items-center space-x-2 hover:text-gold-400 transition-colors group">
                                <i data-lucide="phone" class="w-4 h-4 text-gold-400/60 group-hover:text-gold-400 transition-colors flex-shrink-0"></i>
                                <span>{{ isset($driver) ? $driver->telephone : '+33 6 00 00 00 00' }}</span>
                            </a>
                        </li>
                        {{-- Email — ouvre le client mail de l'utilisateur (Gmail, Outlook, Apple Mail…) --}}
                        <li>
                            <a href="mailto:{{ isset($driver) ? $driver->email : 'contact@chauffeur-prive.fr' }}?subject=Demande%20de%20renseignement{{ isset($driver) ? '%20-%20' . urlencode($driver->nom) : '' }}"
                               class="flex items-center space-x-2 hover:text-gold-400 transition-colors group">
                                <i data-lucide="mail" class="w-4 h-4 text-gold-400/60 group-hover:text-gold-400 transition-colors flex-shrink-0"></i>
                                <span class="break-all">{{ isset($driver) ? $driver->email : 'contact@chauffeur-prive.fr' }}</span>
                            </a>
                        </li>
                    </ul>

                    <h5 class="font-semibold mb-3 text-gold-400">Informations</h5>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Mentions légales</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Politique de confidentialité</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">CGV</a></li>
                    </ul>
                </div>

            </div>

            <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <p class="text-sm text-gray-500">© {{ date('Y') }} {{ isset($driver) ? $driver->nom : 'Chauffeur Privé' }}. Tous droits réservés.</p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-gold-400/20 transition-colors">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-gold-400/20 transition-colors">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ===== JS COMMUN ===== --}}
    <script>
        // Init Lucide icons après chargement DOM
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });

        // Menu mobile
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu    = document.getElementById('mobile-menu');
        mobileMenuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        mobileMenu?.querySelectorAll('a').forEach(link =>
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'))
        );

        // Navbar ombre au scroll
        window.addEventListener('scroll', () => {
            document.getElementById('navbar')?.classList.toggle('shadow-lg', window.pageYOffset > 100);
        });

        // Scroll reveal
        const revealAll = () => {
            document.querySelectorAll('.reveal').forEach(el => {
                if (el.getBoundingClientRect().top < window.innerHeight - 100)
                    el.classList.add('active');
            });
        };
        window.addEventListener('scroll', revealAll);
        revealAll();
    </script>

    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')

</body>
</html>