<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Chauffeur Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/js/app.js'])
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a2e',
                        accent: '#e8b84b',
                        'accent-hover': '#d4a43a',
                        dark: '#1f2937',
                        light: '#f9fafb',
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar { transition: all 0.3s ease; }
        .nav-active { background-color: #e8b84b; color: #1a1a2e !important; font-weight: 600; }
        .nav-active i { color: #1a1a2e !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <div id="sidebar" class="sidebar bg-[#1a1a2e] w-64 flex-shrink-0 flex flex-col">

        {{-- Logo --}}
        <div class="flex items-center space-x-3 p-5 border-b border-white/10">
            <div class="w-9 h-9 rounded-lg bg-[#e8b84b] flex items-center justify-center flex-shrink-0">
                <i class="fas fa-car text-[#1a1a2e] text-base"></i>
            </div>
            <div>
                <span class="text-white font-bold text-lg leading-none">Chauffeur</span>
                <span class="block text-[#e8b84b] text-xs font-medium">Administration</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto p-4 space-y-1">
            <p class="text-white/40 text-xs font-semibold uppercase tracking-widest px-3 mb-3 mt-2">Menu principal</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                <i class="fas fa-tachometer-alt w-5 text-center"></i>
                <span>Tableau de bord</span>
            </a>

            <a href="{{ route('admin.availabilities.index') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.availabilities.*') ? 'nav-active' : '' }}">
                <i class="fas fa-calendar-alt w-5 text-center"></i>
                <span>Disponibilités</span>
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.reservations.*') ? 'nav-active' : '' }}">
                <i class="fas fa-bookmark w-5 text-center"></i>
                <span>Réservations</span>
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.payments.*') ? 'nav-active' : '' }}">
                <i class="fas fa-credit-card w-5 text-center"></i>
                <span>Paiements</span>
            </a>

            <p class="text-white/40 text-xs font-semibold uppercase tracking-widest px-3 mb-3 mt-6">Paramètres</p>

            <a href="{{ route('admin.driver.edit') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.driver.*') ? 'nav-active' : '' }}">
                <i class="fas fa-user-tie w-5 text-center"></i>
                <span>Profil chauffeur</span>
            </a>

            <a href="{{ route('admin.settings') }}"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all {{ request()->routeIs('admin.settings') ? 'nav-active' : '' }}">
                <i class="fas fa-cog w-5 text-center"></i>
                <span>Paramètres</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center space-x-3 w-full px-3 py-2.5 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Header --}}
        <header class="bg-white border-b border-gray-200 flex-shrink-0">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center space-x-4">
                    <button id="sidebarToggle" class="text-gray-500 hover:text-gray-700 lg:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">@yield('page-title', 'Tableau de bord')</h1>
                        @hasSection('page-subtitle')
                            <p class="text-sm text-gray-500">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    {{-- Notifications --}}
                    <button class="relative p-2 rounded-full hover:bg-gray-100 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-[#e8b84b] rounded-full"></span>
                    </button>

                    {{-- Admin badge --}}
                    <div class="flex items-center space-x-2 pl-3 border-l border-gray-200">
                        <div class="w-8 h-8 rounded-full bg-[#1a1a2e] flex items-center justify-center">
                            <i class="fas fa-user text-[#e8b84b] text-sm"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700 hidden sm:block">Administrateur</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Alert messages --}}
        @if(session('success'))
            <div class="mx-6 mt-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center space-x-2">
                <i class="fas fa-check-circle text-green-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-center space-x-2">
                <i class="fas fa-exclamation-circle text-red-500"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
            @yield('content')
        </main>

    </div>
</div>

<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('hidden');
    });
</script>

@stack('scripts')
</body>
</html>