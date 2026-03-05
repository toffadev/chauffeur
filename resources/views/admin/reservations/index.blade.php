@extends('layouts.admin')

@section('title', 'Réservations')
@section('page-title', 'Réservations')
@section('page-subtitle', 'Gérez toutes les réservations clients')

@section('content')

{{-- ===== MESSAGES FLASH ===== --}}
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

{{-- ===== ONGLETS STATUTS ===== --}}
<div class="flex items-center gap-2 mb-6 flex-wrap">
    @foreach([
        ['value' => '',          'label' => 'Toutes',    'count' => $counts['all'],       'color' => 'bg-gray-100 text-gray-700'],
        ['value' => 'confirmed', 'label' => 'Confirmées','count' => $counts['confirmed'],  'color' => 'bg-green-100 text-green-700'],
        ['value' => 'pending',   'label' => 'En attente','count' => $counts['pending'],    'color' => 'bg-yellow-100 text-yellow-700'],
        ['value' => 'cancelled', 'label' => 'Annulées',  'count' => $counts['cancelled'],  'color' => 'bg-red-100 text-red-600'],
    ] as $tab)
    <a href="{{ route('admin.reservations.index', array_merge(request()->except('statut', 'page'), $tab['value'] ? ['statut' => $tab['value']] : [])) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ request('statut', '') === $tab['value'] ? 'bg-[#1a1a2e] text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ $tab['label'] }}
        <span class="px-1.5 py-0.5 rounded-md text-xs font-semibold {{ request('statut', '') === $tab['value'] ? 'bg-white/20 text-white' : $tab['color'] }}">
            {{ $tab['count'] }}
        </span>
    </a>
    @endforeach
</div>

{{-- ===== BARRE DE RECHERCHE ===== --}}
<form method="GET" action="{{ route('admin.reservations.index') }}" id="filterForm">
    @if(request('statut'))
        <input type="hidden" name="statut" value="{{ request('statut') }}">
    @endif
    <div class="flex items-center gap-3 mb-6">
        <div class="relative flex-1 max-w-sm">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400 text-sm"></i>
            </span>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Rechercher un client, email, téléphone…"
                   class="pl-10 block w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
        </div>
        <button type="submit"
                class="px-4 py-2.5 bg-[#1a1a2e] text-white rounded-xl text-sm font-medium hover:bg-[#2d2d4e] transition">
            Rechercher
        </button>
        @if(request('search'))
            <a href="{{ route('admin.reservations.index', request()->except('search', 'page')) }}"
               class="px-4 py-2.5 border border-gray-300 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                Effacer
            </a>
        @endif
    </div>
</form>

{{-- ===== TABLEAU ===== --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-xs text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-3.5 text-left font-medium">#</th>
                    <th class="px-6 py-3.5 text-left font-medium">Client</th>
                    <th class="px-6 py-3.5 text-left font-medium">Créneau</th>
                    <th class="px-6 py-3.5 text-left font-medium">Trajet</th>
                    <th class="px-6 py-3.5 text-left font-medium">Montant</th>
                    <th class="px-6 py-3.5 text-left font-medium">Statut</th>
                    <th class="px-6 py-3.5 text-left font-medium">Date</th>
                    <th class="px-6 py-3.5 text-right font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">

                @forelse($reservations as $reservation)
                <tr class="hover:bg-gray-50/50 transition">

                    {{-- # --}}
                    <td class="px-6 py-4 text-sm font-mono text-gray-500">
                        #{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}
                    </td>

                    {{-- Client --}}
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900">{{ $reservation->nom_client }}</p>
                        <p class="text-xs text-gray-400">{{ $reservation->email }}</p>
                        <p class="text-xs text-gray-400">{{ $reservation->telephone }}</p>
                    </td>

                    {{-- Créneau --}}
                    <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                        @if($reservation->availability)
                            <p class="font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($reservation->availability->date)->translatedFormat('d M Y') }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ \Carbon\Carbon::parse($reservation->availability->start_time)->format('H:i') }}
                                –
                                {{ \Carbon\Carbon::parse($reservation->availability->end_time)->format('H:i') }}
                            </p>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Trajet --}}
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                        <div class="flex items-start gap-1.5">
                            <i class="fas fa-circle text-green-400 text-xs mt-1 flex-shrink-0" style="font-size:6px"></i>
                            <span class="truncate">{{ $reservation->lieu_depart }}</span>
                        </div>
                        <div class="flex items-start gap-1.5 mt-0.5">
                            <i class="fas fa-map-marker-alt text-red-400 text-xs mt-0.5 flex-shrink-0"></i>
                            <span class="truncate">{{ $reservation->destination }}</span>
                        </div>
                        @if($reservation->distance_km)
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-road text-xs"></i>
                                {{ $reservation->distance_km }} km
                            </p>
                        @endif
                    </td>

                    {{-- Montant --}}
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        {{ number_format($reservation->montant, 2, ',', ' ') }} €
                    </td>

                    {{-- Statut --}}
                    <td class="px-6 py-4">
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
                    </td>

                    {{-- Date création --}}
                    <td class="px-6 py-4 text-xs text-gray-400 whitespace-nowrap">
                        {{ $reservation->created_at->translatedFormat('d M Y') }}<br>
                        {{ $reservation->created_at->format('H:i') }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-1">

                            {{-- Voir --}}
                            <a href="{{ route('admin.reservations.show', $reservation->id) }}"
                               class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                               title="Voir le détail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>

                            {{-- Annuler (si pas déjà annulé) --}}
                            @if($reservation->statut !== 'cancelled')
                                <form method="POST"
                                      action="{{ route('admin.reservations.cancel', $reservation->id) }}"
                                      onsubmit="return confirm('Annuler la réservation #{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }} ?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                            title="Annuler">
                                        <i class="fas fa-ban text-sm"></i>
                                    </button>
                                </form>
                            @endif

                        </div>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="8" class="px-6 py-14 text-center">
                        <i class="fas fa-bookmark text-4xl text-gray-200 mb-3 block"></i>
                        <p class="text-gray-400 text-sm">Aucune réservation trouvée.</p>
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($reservations->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-500">
            Affichage de
            <span class="font-medium">{{ $reservations->firstItem() }}–{{ $reservations->lastItem() }}</span>
            sur <span class="font-medium">{{ $reservations->total() }}</span> réservations
        </p>
        <div class="flex items-center gap-1">
            @if($reservations->onFirstPage())
                <span class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg text-gray-300 cursor-not-allowed">
                    <i class="fas fa-chevron-left text-xs"></i>
                </span>
            @else
                <a href="{{ $reservations->previousPageUrl() }}"
                   class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 transition">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
            @endif

            @foreach($reservations->getUrlRange(1, $reservations->lastPage()) as $page => $url)
                @if($page == $reservations->currentPage())
                    <span class="px-3 py-1.5 text-sm bg-[#1a1a2e] text-white rounded-lg font-medium">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition">{{ $page }}</a>
                @endif
            @endforeach

            @if($reservations->hasMorePages())
                <a href="{{ $reservations->nextPageUrl() }}"
                   class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 transition">
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
            @else
                <span class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg text-gray-300 cursor-not-allowed">
                    <i class="fas fa-chevron-right text-xs"></i>
                </span>
            @endif
        </div>
    </div>
    @endif
</div>

@endsection