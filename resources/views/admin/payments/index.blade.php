@extends('layouts.admin')

@section('title', 'Paiements')
@section('page-title', 'Paiements')
@section('page-subtitle', 'Suivi de toutes les transactions')

@section('content')

{{-- ===== KPI CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total encaissé</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ number_format($totals['total'], 2, ',', ' ') }} €
                </h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#e8b84b]/20 flex items-center justify-center">
                <i class="fas fa-euro-sign text-[#e8b84b] text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">En attente</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totals['pending'] }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-yellow-500 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Échoués</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totals['failed'] }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center">
                <i class="fas fa-times-circle text-red-500 text-lg"></i>
            </div>
        </div>
    </div>

</div>

{{-- ===== FILTRES ===== --}}
<form method="GET" action="{{ route('admin.payments.index') }}" id="filterForm">
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 mb-6 flex-wrap">

    {{-- Recherche --}}
    <div class="relative flex-1 max-w-sm">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <i class="fas fa-search text-gray-400 text-sm"></i>
        </span>
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Nom client, email, transaction ID…"
               class="pl-10 block w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
    </div>

    {{-- Filtre statut --}}
    <div class="relative">
        <select name="status"
                onchange="document.getElementById('filterForm').submit()"
                class="appearance-none pl-4 pr-8 py-2.5 border border-gray-300 rounded-xl text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
            <option value="">Tous les statuts</option>
            <option value="succeeded" {{ request('status') === 'succeeded' ? 'selected' : '' }}>Réussi</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>En attente</option>
            <option value="failed"    {{ request('status') === 'failed'    ? 'selected' : '' }}>Échoué</option>
            <option value="refunded"  {{ request('status') === 'refunded'  ? 'selected' : '' }}>Remboursé</option>
        </select>
        <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
    </div>

    {{-- Filtre provider --}}
    <div class="relative">
        <select name="provider"
                onchange="document.getElementById('filterForm').submit()"
                class="appearance-none pl-4 pr-8 py-2.5 border border-gray-300 rounded-xl text-sm bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#e8b84b] focus:border-transparent transition">
            <option value="">Tous les providers</option>
            <option value="stripe" {{ request('provider') === 'stripe' ? 'selected' : '' }}>Stripe</option>
            <option value="paypal" {{ request('provider') === 'paypal' ? 'selected' : '' }}>PayPal</option>
        </select>
        <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
    </div>

    <button type="submit"
            class="px-4 py-2.5 bg-[#1a1a2e] text-white rounded-xl text-sm font-medium hover:bg-[#2d2d4e] transition">
        Rechercher
    </button>

    @if(request('search') || request('status') || request('provider'))
        <a href="{{ route('admin.payments.index') }}"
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
                    <th class="px-6 py-3.5 text-left font-medium">Transaction</th>
                    <th class="px-6 py-3.5 text-left font-medium">Réservation</th>
                    <th class="px-6 py-3.5 text-left font-medium">Client</th>
                    <th class="px-6 py-3.5 text-left font-medium">Provider</th>
                    <th class="px-6 py-3.5 text-left font-medium">Montant</th>
                    <th class="px-6 py-3.5 text-left font-medium">Statut</th>
                    <th class="px-6 py-3.5 text-left font-medium">Date</th>
                    <th class="px-6 py-3.5 text-right font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">

                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50/50 transition">

                    {{-- Transaction ID --}}
                    <td class="px-6 py-4">
                        <p class="text-xs font-mono text-gray-500 truncate max-w-32">
                            {{ $payment->transaction_id ?? '—' }}
                        </p>
                    </td>

                    {{-- Réservation --}}
                    <td class="px-6 py-4 text-sm">
                        @if($payment->reservation)
                            <a href="{{ route('admin.reservations.show', $payment->reservation->id) }}"
                               class="font-medium text-[#1a1a2e] hover:text-[#e8b84b] transition">
                                #{{ str_pad($payment->reservation->id, 4, '0', STR_PAD_LEFT) }}
                            </a>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Client --}}
                    <td class="px-6 py-4">
                        @if($payment->reservation)
                            <p class="text-sm font-medium text-gray-900">{{ $payment->reservation->nom_client }}</p>
                            <p class="text-xs text-gray-400">{{ $payment->reservation->email }}</p>
                        @else
                            <span class="text-gray-300 text-sm">—</span>
                        @endif
                    </td>

                    {{-- Provider --}}
                    <td class="px-6 py-4">
                        @if($payment->provider === 'stripe')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700">
                                <i class="fab fa-stripe-s"></i> Stripe
                            </span>
                        @elseif($payment->provider === 'paypal')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                <i class="fab fa-paypal"></i> PayPal
                            </span>
                        @else
                            <span class="text-sm text-gray-500 capitalize">{{ $payment->provider }}</span>
                        @endif
                    </td>

                    {{-- Montant --}}
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        {{ number_format($payment->amount, 2, ',', ' ') }} €
                    </td>

                    {{-- Statut --}}
                    <td class="px-6 py-4">
                        @php
                            $statusConfig = match($payment->status) {
                                'succeeded' => ['bg-green-100 text-green-700', 'bg-green-500',  'Réussi'],
                                'pending'   => ['bg-yellow-100 text-yellow-700','bg-yellow-400','En attente'],
                                'failed'    => ['bg-red-100 text-red-600',     'bg-red-400',    'Échoué'],
                                'refunded'  => ['bg-gray-100 text-gray-600',   'bg-gray-400',   'Remboursé'],
                                default     => ['bg-gray-100 text-gray-500',   'bg-gray-300',   ucfirst($payment->status)],
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusConfig[0] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusConfig[1] }}"></span>
                            {{ $statusConfig[2] }}
                        </span>
                    </td>

                    {{-- Date --}}
                    <td class="px-6 py-4 text-xs text-gray-400 whitespace-nowrap">
                        {{ $payment->created_at->translatedFormat('d M Y') }}<br>
                        {{ $payment->created_at->format('H:i') }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end">
                            @if($payment->reservation)
                                <a href="{{ route('admin.reservations.show', $payment->reservation->id) }}"
                                   class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                   title="Voir la réservation">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                            @endif
                        </div>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="8" class="px-6 py-14 text-center">
                        <i class="fas fa-credit-card text-4xl text-gray-200 mb-3 block"></i>
                        <p class="text-gray-400 text-sm">Aucun paiement enregistré.</p>
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($payments->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-500">
            Affichage de
            <span class="font-medium">{{ $payments->firstItem() }}–{{ $payments->lastItem() }}</span>
            sur <span class="font-medium">{{ $payments->total() }}</span> paiements
        </p>
        <div class="flex items-center gap-1">
            @if($payments->onFirstPage())
                <span class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg text-gray-300 cursor-not-allowed">
                    <i class="fas fa-chevron-left text-xs"></i>
                </span>
            @else
                <a href="{{ $payments->previousPageUrl() }}"
                   class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 transition">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
            @endif

            @foreach($payments->getUrlRange(1, $payments->lastPage()) as $page => $url)
                @if($page == $payments->currentPage())
                    <span class="px-3 py-1.5 text-sm bg-[#1a1a2e] text-white rounded-lg font-medium">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition">{{ $page }}</a>
                @endif
            @endforeach

            @if($payments->hasMorePages())
                <a href="{{ $payments->nextPageUrl() }}"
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