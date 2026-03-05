@extends('layouts.admin')

@section('title', 'Disponibilités')
@section('page-title', 'Gestion des disponibilités')
@section('page-subtitle', 'Cliquez sur une date pour créer un créneau, sur un créneau pour le gérer')

@section('content')

{{-- ===== MESSAGES FLASH ===== --}}
@if(session('success'))
    <div id="flashSuccess" class="mb-5 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center space-x-2">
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

{{-- ===== BARRE D'ACTIONS ===== --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        {{-- Légende --}}
        <div class="flex items-center gap-4 text-sm text-gray-600">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>Disponible</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>Réservé</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-gray-400 inline-block"></span>Bloqué</span>
        </div>
    </div>
    <a href="{{ route('admin.availabilities.create') }}"
       class="flex items-center space-x-2 px-4 py-2.5 bg-[#1a1a2e] text-white rounded-xl text-sm font-medium hover:bg-[#2d2d4e] transition shadow-sm">
        <i class="fas fa-plus"></i>
        <span>Nouveau créneau</span>
    </a>
</div>

{{-- ===== CALENDRIER ===== --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div id="adminCalendar"></div>
</div>

{{-- ===== POPOVER DÉTAIL CRÉNEAU ===== --}}
<div id="slotPopover"
     class="hidden fixed z-50 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden"
     style="top:0;left:0">

    {{-- Header coloré selon statut --}}
    <div id="popoverHeader" class="px-5 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <span id="popoverStatusDot" class="w-2.5 h-2.5 rounded-full"></span>
            <span id="popoverStatus" class="text-sm font-semibold text-white"></span>
        </div>
        <button onclick="closePopover()" class="text-white/70 hover:text-white transition">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- Corps --}}
    <div class="px-5 py-4 space-y-3">

        {{-- Date & horaires --}}
        <div class="flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fas fa-calendar text-gray-500 text-xs"></i>
            </div>
            <div>
                <p id="popoverDate" class="text-sm font-semibold text-gray-900"></p>
                <p id="popoverTime" class="text-xs text-gray-500"></p>
            </div>
        </div>

        {{-- Tarif --}}
        <div class="flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fas fa-euro-sign text-yellow-500 text-xs"></i>
            </div>
            <div>
                <p id="popoverTarif" class="text-sm font-semibold text-gray-900"></p>
                <p id="popoverMontant" class="text-xs text-gray-500"></p>
            </div>
        </div>

        {{-- Client (si réservé) --}}
        <div id="popoverClientBlock" class="hidden flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fas fa-user text-blue-500 text-xs"></i>
            </div>
            <div>
                <p id="popoverClientName" class="text-sm font-semibold text-gray-900"></p>
                <p id="popoverClientContact" class="text-xs text-gray-500"></p>
            </div>
        </div>

        {{-- Note --}}
        <div id="popoverNoteBlock" class="hidden flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                <i class="fas fa-sticky-note text-purple-400 text-xs"></i>
            </div>
            <p id="popoverNote" class="text-xs text-gray-500 leading-relaxed"></p>
        </div>

    </div>

    {{-- Actions --}}
    <div id="popoverActions" class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center gap-2">
        <a id="popoverEditBtn"
           href="#"
           class="flex-1 flex items-center justify-center space-x-1.5 px-3 py-2 bg-[#1a1a2e] text-white rounded-lg text-xs font-medium hover:bg-[#2d2d4e] transition">
            <i class="fas fa-edit"></i>
            <span>Modifier</span>
        </a>
        <form id="popoverDeleteForm" method="POST" class="flex-1"
              onsubmit="return confirm('Supprimer ce créneau définitivement ?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full flex items-center justify-center space-x-1.5 px-3 py-2 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                <i class="fas fa-trash"></i>
                <span>Supprimer</span>
            </button>
        </form>
        <a id="popoverReservationBtn"
           href="#"
           class="hidden flex-1 flex items-center justify-center space-x-1.5 px-3 py-2 bg-blue-50 text-blue-600 rounded-lg text-xs font-medium hover:bg-blue-100 transition">
            <i class="fas fa-eye"></i>
            <span>Réservation</span>
        </a>
    </div>
</div>

{{-- Overlay pour fermer le popover --}}
<div id="popoverOverlay" class="hidden fixed inset-0 z-40" onclick="closePopover()"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const { Calendar, dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin, frLocale } = window.FullCalendar;

    const calendarEl = document.getElementById('adminCalendar');

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin],
        locale: frLocale,
        initialView: 'dayGridMonth',
        height: 'auto',
        firstDay: 1, // Lundi en premier

        // Boutons de navigation
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },

        buttonText: {
            today:        'Aujourd\'hui',
            month:        'Mois',
            week:         'Semaine',
            day:          'Jour',
            list:         'Liste',
        },

        // Chargement dynamique des événements via l'API
        events: {
            url:    '{{ route('admin.availabilities.calendar-feed') }}',
            method: 'GET',
            failure: function () {
                alert('Erreur lors du chargement des créneaux.');
            },
        },

        // Clic sur une date vide → formulaire de création avec date pré-remplie
        dateClick: function (info) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (info.date < today) return; // Ignorer les dates passées
            window.location.href = '{{ route('admin.availabilities.create') }}?date=' + info.dateStr;
        },

        // Clic sur un créneau existant → popover
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            info.jsEvent.stopPropagation();
            showPopover(info.event, info.jsEvent);
        },

        // Style des événements
        eventDisplay: 'block',
        eventTimeFormat: {
            hour:   '2-digit',
            minute: '2-digit',
            hour12: false,
        },

        // Mise en forme des jours passés
        dayCellClassNames: function (arg) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (arg.date < today) return ['fc-day-past'];
            return [];
        },
    });

    calendar.render();

    // Auto-dismiss flash message
    const flash = document.getElementById('flashSuccess');
    if (flash) setTimeout(() => flash.style.display = 'none', 4000);

    // ── POPOVER ─────────────────────────────────────────────────

    function showPopover(event, jsEvent) {
        const props  = event.extendedProps;
        const popover = document.getElementById('slotPopover');
        const overlay = document.getElementById('popoverOverlay');

        // Header couleur selon statut
        const headerColors = {
            available: 'bg-green-600',
            reserved:  'bg-red-600',
            blocked:   'bg-gray-500',
        };
        const statusLabels = {
            available: 'Disponible',
            reserved:  'Réservé',
            blocked:   'Bloqué',
        };

        const header = document.getElementById('popoverHeader');
        header.className = 'px-5 py-4 flex items-center justify-between ' + (headerColors[props.status] || 'bg-gray-500');

        document.getElementById('popoverStatus').textContent    = statusLabels[props.status] || props.status;
        document.getElementById('popoverStatusDot').className   = 'w-2.5 h-2.5 rounded-full bg-white/60';

        // Date & heures
        const dateObj  = event.start;
        const dateStr  = dateObj.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const startStr = event.start.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        const endStr   = event.end ? event.end.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : '';

        document.getElementById('popoverDate').textContent = dateStr.charAt(0).toUpperCase() + dateStr.slice(1);
        document.getElementById('popoverTime').textContent = startStr + (endStr ? ' → ' + endStr : '');

        // Tarif
        const tarifLabels = { horaire: 'Par heure', fixe: 'Forfait fixe', distance: 'Par kilomètre' };
        document.getElementById('popoverTarif').textContent   = tarifLabels[props.tarif_type] || '';
        document.getElementById('popoverMontant').textContent = props.tarif_type === 'distance'
            ? props.tarif_valeur + ' €/km'
            : props.montant_estime + ' € estimé';

        // Client (si réservé)
        const clientBlock = document.getElementById('popoverClientBlock');
        if (props.reservation) {
            document.getElementById('popoverClientName').textContent    = props.reservation.nom_client;
            document.getElementById('popoverClientContact').textContent = props.reservation.email + ' · ' + props.reservation.telephone;
            clientBlock.classList.remove('hidden');
        } else {
            clientBlock.classList.add('hidden');
        }

        // Note
        const noteBlock = document.getElementById('popoverNoteBlock');
        if (props.note) {
            document.getElementById('popoverNote').textContent = props.note;
            noteBlock.classList.remove('hidden');
        } else {
            noteBlock.classList.add('hidden');
        }

        // Boutons d'action
        const editBtn   = document.getElementById('popoverEditBtn');
        const deleteForm = document.getElementById('popoverDeleteForm');
        const resaBtn   = document.getElementById('popoverReservationBtn');

        editBtn.href = `/admin/availabilities/${event.id}/edit`;
        deleteForm.action = `/admin/availabilities/${event.id}`;

        // Masquer supprimer si réservé
        if (props.status === 'reserved') {
            deleteForm.classList.add('hidden');
            if (props.reservation) {
                resaBtn.href = `/admin/reservations/${props.reservation.id}`;
                resaBtn.classList.remove('hidden');
            }
        } else {
            deleteForm.classList.remove('hidden');
            resaBtn.classList.add('hidden');
        }

        // Positionnement du popover
        popover.classList.remove('hidden');
        overlay.classList.remove('hidden');

        const rect    = jsEvent.target.getBoundingClientRect();
        const scrollY = window.scrollY;
        const scrollX = window.scrollX;

        let top  = rect.bottom + scrollY + 8;
        let left = rect.left  + scrollX;

        // Débordement à droite
        if (left + 320 > window.innerWidth) {
            left = window.innerWidth - 336;
        }
        // Débordement en bas
        if (top + 350 > window.innerHeight + scrollY) {
            top = rect.top + scrollY - 358;
        }

        popover.style.top  = top  + 'px';
        popover.style.left = left + 'px';
    }

    window.closePopover = function () {
        document.getElementById('slotPopover').classList.add('hidden');
        document.getElementById('popoverOverlay').classList.add('hidden');
    };
});
</script>

{{-- Style FullCalendar personnalisé --}}
<style>
    /* Toolbar */
    .fc .fc-toolbar-title          { font-size: 1.1rem; font-weight: 700; color: #1a1a2e; }
    .fc .fc-button                 { background: #1a1a2e !important; border-color: #1a1a2e !important; border-radius: 0.5rem !important; font-size: 0.75rem !important; padding: 0.4rem 0.85rem !important; }
    .fc .fc-button:hover           { background: #2d2d4e !important; }
    .fc .fc-button-active          { background: #e8b84b !important; border-color: #e8b84b !important; color: #1a1a2e !important; font-weight: 700 !important; }
    .fc .fc-button-primary:not(:disabled):active { background: #e8b84b !important; border-color: #e8b84b !important; }

    /* Grille */
    .fc .fc-col-header-cell        { background: #f9fafb; padding: 0.5rem 0; }
    .fc .fc-col-header-cell-cushion{ font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none !important; }
    .fc .fc-daygrid-day-number     { font-size: 0.8rem; color: #374151; text-decoration: none !important; padding: 6px 8px; }
    .fc .fc-day-today              { background: #fffbeb !important; }
    .fc .fc-day-past .fc-daygrid-day-number { color: #d1d5db; }
    .fc .fc-day-past               { background: #fafafa; }

    /* Événements */
    .fc-event                      { border-radius: 6px !important; padding: 2px 6px !important; font-size: 0.72rem !important; cursor: pointer; border: none !important; }
    .fc-event:hover                { opacity: 0.85; transform: translateY(-1px); transition: all .15s; }
    .fc-event-title                { font-weight: 600; }

    /* Vue semaine/jour */
    .fc .fc-timegrid-slot          { height: 40px; }
    .fc .fc-timegrid-axis          { font-size: 0.7rem; color: #9ca3af; }

    /* Curseur pointer sur les jours cliquables */
    .fc .fc-daygrid-day:not(.fc-day-past) { cursor: pointer; }
    .fc .fc-daygrid-day:not(.fc-day-past):hover .fc-daygrid-day-frame { background: #f0f9f0; }
</style>
@endpush