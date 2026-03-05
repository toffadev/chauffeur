@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de votre activité')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')

{{-- ===== KPI CARDS ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    {{-- Réservations totales --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Réservations totales</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">124</h3>
                <p class="text-sm text-green-600 mt-1 flex items-center">
                    <i class="fas fa-arrow-up mr-1 text-xs"></i> +8% ce mois
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#1a1a2e]/10 flex items-center justify-center">
                <i class="fas fa-bookmark text-[#1a1a2e] text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Revenus du mois --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Revenus du mois</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">3 840 €</h3>
                <p class="text-sm text-green-600 mt-1 flex items-center">
                    <i class="fas fa-arrow-up mr-1 text-xs"></i> +15% vs mois dernier
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#e8b84b]/20 flex items-center justify-center">
                <i class="fas fa-euro-sign text-[#e8b84b] text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Créneaux disponibles --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Créneaux disponibles</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">18</h3>
                <p class="text-sm text-gray-400 mt-1">Sur les 7 prochains jours</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                <i class="fas fa-calendar-check text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Paiements en attente --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">En attente de paiement</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">3</h3>
                <p class="text-sm text-orange-500 mt-1 flex items-center">
                    <i class="fas fa-clock mr-1 text-xs"></i> À vérifier
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-orange-500 text-xl"></i>
            </div>
        </div>
    </div>
</div>

{{-- ===== CHARTS ROW ===== --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

    {{-- Revenus mensuels --}}
    <div class="xl:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-semibold text-gray-900">Revenus mensuels</h2>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-xs font-medium bg-[#1a1a2e] text-white rounded-lg">2024</button>
                <button class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">2023</button>
            </div>
        </div>
        <div style="height:260px">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    {{-- Statuts réservations --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h2 class="text-base font-semibold text-gray-900 mb-5">Statuts des réservations</h2>
        <div style="height:200px" class="flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
        <div class="mt-5 space-y-2">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span class="text-sm text-gray-600">Confirmées</span>
                </div>
                <span class="text-sm font-semibold text-gray-900">89</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-[#e8b84b]"></span>
                    <span class="text-sm text-gray-600">En attente</span>
                </div>
                <span class="text-sm font-semibold text-gray-900">22</span>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-red-400"></span>
                    <span class="text-sm text-gray-600">Annulées</span>
                </div>
                <span class="text-sm font-semibold text-gray-900">13</span>
            </div>
        </div>
    </div>
</div>

{{-- ===== BOTTOM ROW ===== --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    {{-- Dernières réservations --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Dernières réservations</h2>
            <a href="{{ route('admin.reservations.index') }}" class="text-sm text-[#e8b84b] hover:underline font-medium">
                Voir tout
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-medium">Client</th>
                        <th class="px-6 py-3 text-left font-medium">Créneau</th>
                        <th class="px-6 py-3 text-left font-medium">Montant</th>
                        <th class="px-6 py-3 text-left font-medium">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-3.5">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Jean Dupont</p>
                                <p class="text-xs text-gray-400">jean@exemple.com</p>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-sm text-gray-600">15 mars, 09h00</td>
                        <td class="px-6 py-3.5 text-sm font-semibold text-gray-900">120 €</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Confirmée</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-3.5">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Marie Martin</p>
                                <p class="text-xs text-gray-400">marie@exemple.com</p>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-sm text-gray-600">16 mars, 14h00</td>
                        <td class="px-6 py-3.5 text-sm font-semibold text-gray-900">85 €</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">En attente</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-3.5">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Pierre Bernard</p>
                                <p class="text-xs text-gray-400">pierre@exemple.com</p>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-sm text-gray-600">17 mars, 08h30</td>
                        <td class="px-6 py-3.5 text-sm font-semibold text-gray-900">200 €</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Confirmée</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-3.5">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Sophie Leroy</p>
                                <p class="text-xs text-gray-400">sophie@exemple.com</p>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-sm text-gray-600">18 mars, 11h00</td>
                        <td class="px-6 py-3.5 text-sm font-semibold text-gray-900">65 €</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">Annulée</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Prochains créneaux + activité récente --}}
    <div class="space-y-5">

        {{-- Prochains créneaux disponibles --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Prochains créneaux</h2>
                <a href="{{ route('admin.availabilities.index') }}" class="text-sm text-[#e8b84b] hover:underline font-medium">
                    Gérer
                </a>
            </div>
            <div class="p-4 space-y-2">
                @foreach([
                    ['date' => 'Lun 15 mars', 'start' => '09:00', 'end' => '12:00', 'status' => 'available'],
                    ['date' => 'Lun 15 mars', 'start' => '14:00', 'end' => '18:00', 'status' => 'reserved'],
                    ['date' => 'Mar 16 mars', 'start' => '08:00', 'end' => '10:00', 'status' => 'available'],
                    ['date' => 'Mer 17 mars', 'start' => '10:00', 'end' => '14:00', 'status' => 'available'],
                ] as $slot)
                <div class="flex items-center justify-between px-4 py-3 rounded-lg bg-gray-50 border border-gray-100">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 rounded-full {{ $slot['status'] === 'available' ? 'bg-green-500' : 'bg-red-400' }}"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $slot['date'] }}</p>
                            <p class="text-xs text-gray-400">{{ $slot['start'] }} – {{ $slot['end'] }}</p>
                        </div>
                    </div>
                    <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $slot['status'] === 'available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $slot['status'] === 'available' ? 'Disponible' : 'Réservé' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Activité récente --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">Activité récente</h2>
            </div>
            <div class="p-4 space-y-3">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800"><span class="font-medium">Paiement confirmé</span> — Réservation #0042</p>
                        <p class="text-xs text-gray-400 mt-0.5">Il y a 12 minutes</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bookmark text-blue-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800"><span class="font-medium">Nouvelle réservation</span> — Marie Martin</p>
                        <p class="text-xs text-gray-400 mt-0.5">Il y a 1 heure</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-[#e8b84b]/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar-plus text-[#e8b84b] text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-800"><span class="font-medium">Créneau ajouté</span> — Vendredi 21 mars</p>
                        <p class="text-xs text-gray-400 mt-0.5">Il y a 3 heures</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Revenue chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'bar',
        data: {
            labels: ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'],
            datasets: [{
                label: 'Revenus (€)',
                data: [1200, 1800, 2400, 2100, 3200, 2800, 3400, 2900, 3100, 3600, 3800, 3840],
                backgroundColor: 'rgba(232, 184, 75, 0.85)',
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { color: '#9ca3af' } },
                x: { grid: { display: false }, ticks: { color: '#9ca3af' } }
            }
        }
    });

    // Status doughnut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Confirmées', 'En attente', 'Annulées'],
            datasets: [{ data: [89, 22, 13], backgroundColor: ['#22c55e','#e8b84b','#f87171'], borderWidth: 0 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '72%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush