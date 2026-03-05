@extends('layouts.client')

@section('title', 'Réservation — Choisissez un créneau')

@section('content')
<div class="min-h-screen pt-24 pb-16 bg-navy-950">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-12 reveal active">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-400/10 border border-gold-400/20 mb-4">
                <i data-lucide="calendar" class="w-4 h-4 text-gold-400"></i>
                <span class="text-sm text-gold-400 uppercase tracking-wider">Agenda</span>
            </div>
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">
                Choisissez votre <span class="gold-gradient-text">créneau</span>
            </h1>
            <p class="text-gray-400">Sélectionnez une date disponible puis choisissez votre horaire.</p>
        </div>

        {{-- Alerte erreur --}}
        @if(session('error'))
            <div class="mb-6 px-4 py-3 bg-red-900/50 border border-red-500/50 text-red-300 rounded-xl flex items-center space-x-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Layout Calendly --}}
        <div class="grid lg:grid-cols-5 gap-8 items-start">

            {{-- ── COLONNE GAUCHE : Mini-calendrier ─────────────────── --}}
            <div class="lg:col-span-2">
                <div class="rounded-2xl bg-white/5 border border-white/10 p-6 sticky top-28">

                    {{-- Navigation mois --}}
                    <div class="flex items-center justify-between mb-6">
                        <button id="prevMonth"
                                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 transition flex items-center justify-center text-gray-300 hover:text-white">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <h2 id="calendarTitle" class="font-serif text-lg font-bold text-white"></h2>
                        <button id="nextMonth"
                                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 transition flex items-center justify-center text-gray-300 hover:text-white">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>

                    {{-- Jours de la semaine --}}
                    <div class="grid grid-cols-7 mb-2">
                        @foreach(['L','M','M','J','V','S','D'] as $d)
                            <div class="text-center text-xs font-semibold text-gray-500 py-1">{{ $d }}</div>
                        @endforeach
                    </div>

                    {{-- Grille des jours --}}
                    <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>

                    {{-- Légende --}}
                    <div class="flex items-center justify-center gap-4 mt-5 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-gold-400 inline-block"></span>
                            Disponible
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-white/20 inline-block"></span>
                            Indisponible
                        </span>
                    </div>

                </div>
            </div>

            {{-- ── COLONNE DROITE : Créneaux du jour ────────────────── --}}
            <div class="lg:col-span-3">

                {{-- État initial --}}
                <div id="slotsPlaceholder" class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gold-400/10 border border-gold-400/20 flex items-center justify-center mb-4">
                        <i data-lucide="calendar-days" class="w-7 h-7 text-gold-400"></i>
                    </div>
                    <h3 class="font-serif text-xl text-gray-400 mb-2">Sélectionnez une date</h3>
                    <p class="text-gray-600 text-sm">Les créneaux disponibles apparaîtront ici.</p>
                </div>

                {{-- Loader --}}
                <div id="slotsLoader" class="hidden flex flex-col items-center justify-center py-20">
                    <div class="w-8 h-8 border-2 border-gold-400/30 border-t-gold-400 rounded-full animate-spin mb-3"></div>
                    <p class="text-gray-500 text-sm">Chargement des créneaux…</p>
                </div>

                {{-- Résultats --}}
                <div id="slotsResult" class="hidden">
                    <div id="slotsDateTitle" class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gold-400/10 border border-gold-400/20 flex items-center justify-center flex-shrink-0">
                            <span id="slotsDay" class="font-serif font-bold text-gold-400 text-sm"></span>
                        </div>
                        <div>
                            <p id="slotsDayName" class="font-semibold text-white capitalize"></p>
                            <p id="slotsFullDate" class="text-sm text-gray-400 capitalize"></p>
                        </div>
                    </div>
                    <div id="slotsList" class="space-y-3"></div>
                </div>

                {{-- Aucun créneau --}}
                <div id="slotsEmpty" class="hidden flex flex-col items-center justify-center py-20 text-center">
                    <i data-lucide="calendar-x" class="w-12 h-12 text-gray-600 mb-3"></i>
                    <h3 class="font-serif text-xl text-gray-500 mb-1">Aucun créneau ce jour</h3>
                    <p class="text-gray-600 text-sm">Essayez une autre date.</p>
                </div>

            </div>
        </div>
    </div>

    {{-- ── MODAL DE CONFIRMATION ──────────────────────────────────── --}}
    <div id="confirmModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">

        {{-- Overlay --}}
        <div id="modalOverlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

        {{-- Carte --}}
        <div class="relative w-full max-w-md bg-[#0f1628] border border-white/10 rounded-2xl shadow-2xl overflow-hidden">

            {{-- Header --}}
            <div class="px-6 pt-6 pb-4 border-b border-white/10">
                <div class="flex items-center space-x-3 mb-1">
                    <div class="w-8 h-8 rounded-lg bg-gold-400/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3 class="font-serif text-lg font-bold text-white">Confirmer ce créneau</h3>
                </div>
                <p class="text-sm text-gray-400 ml-11">Vérifiez les détails avant de continuer.</p>
            </div>

            {{-- Corps --}}
            <div class="px-6 py-5 space-y-4">

                {{-- Date --}}
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Date</p>
                        <p id="modalDate" class="text-sm font-semibold text-white"></p>
                    </div>
                </div>

                {{-- Horaire --}}
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Horaire</p>
                        <p id="modalHours" class="text-sm font-semibold text-white"></p>
                    </div>
                </div>

                {{-- Tarif --}}
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Tarification</p>
                        <p id="modalTarif" class="text-sm font-semibold text-white"></p>
                    </div>
                </div>

                {{-- Prix --}}
                <div class="mt-2 p-4 rounded-xl bg-gold-400/5 border border-gold-400/20 text-center">
                    <p class="text-xs text-gray-500 mb-1">Montant estimé</p>
                    <p id="modalPrice" class="text-2xl font-bold text-gold-400"></p>
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-6 pb-6 flex gap-3">
                <button id="modalCancelBtn"
                        class="flex-1 px-4 py-3 rounded-xl border border-white/10 text-gray-300 hover:bg-white/5 transition text-sm font-medium">
                    Changer de créneau
                </button>
                <button id="modalConfirmBtn"
                        class="flex-1 px-4 py-3 rounded-xl bg-gold-400 text-navy-950 font-bold hover:bg-gold-300 transition text-sm flex items-center justify-center space-x-2">
                    <span>Continuer</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {

    // ── État global ──────────────────────────────────────────────
    let currentYear, currentMonth;
    let availableDays = [];
    let allSlotsData  = {};
    let selectedDate  = null;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    // ── Initialisation ───────────────────────────────────────────
    function init() {
        currentYear  = today.getFullYear();
        currentMonth = today.getMonth() + 1;
        loadMonth(currentYear, currentMonth, true); // true = auto-select
    }

    // ── Chargement des jours disponibles du mois via AJAX ────────
    function loadMonth(year, month, autoSelect = false) {
        setCalendarTitle(year, month);
        renderCalendarSkeleton(year, month);

        fetch(`/api/slots?mois=${month}&annee=${year}`)
            .then(r => r.json())
            .then(data => {
                availableDays = data.availableDays || [];
                allSlotsData  = data.slots || {};
                renderCalendar(year, month);

                // Auto-sélection du premier jour disponible
                if (autoSelect && availableDays.length > 0) {
                    // Trier et prendre le plus proche d'aujourd'hui
                    const sorted  = [...availableDays].sort();
                    const todayStr = formatDate(today);
                    const best    = sorted.find(d => d >= todayStr) || sorted[0];
                    const bestDate = new Date(best + 'T00:00:00');
                    selectDate(best, bestDate.getDate(), year, month, false);
                }
            })
            .catch(() => renderCalendar(year, month));
    }

    // ── Titre du mois ─────────────────────────────────────────────
    function setCalendarTitle(year, month) {
        const d = new Date(year, month - 1, 1);
        document.getElementById('calendarTitle').textContent =
            d.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' })
             .replace(/^\w/, c => c.toUpperCase());
    }

    // ── Squelette de chargement ───────────────────────────────────
    function renderCalendarSkeleton(year, month) {
        const grid = document.getElementById('calendarGrid');
        grid.innerHTML = '';
        const firstDay    = (new Date(year, month - 1, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(year, month, 0).getDate();
        for (let i = 0; i < firstDay; i++) grid.appendChild(emptyCell());
        for (let d = 1; d <= daysInMonth; d++) {
            const cell = document.createElement('div');
            cell.className = 'aspect-square rounded-lg bg-white/5 animate-pulse';
            grid.appendChild(cell);
        }
    }

    // ── Rendu du calendrier ───────────────────────────────────────
    function renderCalendar(year, month) {
        const grid = document.getElementById('calendarGrid');
        grid.innerHTML = '';

        const firstDay    = (new Date(year, month - 1, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(year, month, 0).getDate();

        for (let i = 0; i < firstDay; i++) grid.appendChild(emptyCell());

        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = formatDate(new Date(year, month - 1, d));
            const dateObj = new Date(year, month - 1, d);
            const isPast  = dateObj < today;
            const isAvail = availableDays.includes(dateStr);
            const isToday = dateObj.toDateString() === today.toDateString();
            const isSel   = dateStr === selectedDate;

            const cell = document.createElement('button');
            cell.type  = 'button';
            cell.textContent = d;

            let cls = 'aspect-square w-full rounded-lg text-sm font-medium transition-all duration-150 flex items-center justify-center relative ';

            if (isSel) {
                cls += 'bg-gold-400 text-navy-950 font-bold shadow-lg shadow-gold-400/30 scale-110 ';
            } else if (isAvail && !isPast) {
                cls += 'bg-gold-400/15 text-gold-400 border border-gold-400/40 hover:bg-gold-400 hover:text-navy-950 hover:scale-105 cursor-pointer ';
                // Point indicateur
                const dot = document.createElement('span');
                dot.className = 'absolute bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-gold-400';
                cell.appendChild(dot);
            } else if (isToday && !isAvail) {
                cls += 'border border-white/20 text-white/40 cursor-not-allowed ';
            } else if (isPast) {
                cls += 'text-gray-700 cursor-default ';
            } else {
                cls += 'text-gray-500 cursor-default ';
            }

            cell.className = cls;

            if (isAvail && !isPast) {
                cell.addEventListener('click', () => selectDate(dateStr, d, year, month, true));
            } else {
                cell.disabled = true;
            }

            grid.appendChild(cell);
        }
    }

    function emptyCell() {
        const d = document.createElement('div');
        d.className = 'aspect-square';
        return d;
    }

    // ── Sélection d'une date ──────────────────────────────────────
    function selectDate(dateStr, day, year, month, scrollToSlots = true) {
        selectedDate = dateStr;
        renderCalendar(year, month);

        show('slotsLoader');
        hide('slotsPlaceholder');
        hide('slotsResult');
        hide('slotsEmpty');

        // Les données sont déjà en mémoire, pas besoin de refetch
        const daySlots = allSlotsData[dateStr] || [];
        setTimeout(() => renderSlots(dateStr, daySlots), 150); // légère pause pour l'effet loader

        if (scrollToSlots) {
            setTimeout(() => {
                document.getElementById('slotsResult')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 400);
        }
    }

    // ── Rendu des créneaux ────────────────────────────────────────
    function renderSlots(dateStr, slots) {
        hide('slotsLoader');

        if (!slots || slots.length === 0) {
            show('slotsEmpty');
            return;
        }

        const dateObj  = new Date(dateStr + 'T00:00:00');
        const dayNum   = dateObj.getDate();
        const isToday  = dateObj.toDateString() === today.toDateString();
        const dayName  = dateObj.toLocaleDateString('fr-FR', { weekday: 'long' });
        const fullDate = dateObj.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });

        document.getElementById('slotsDay').textContent      = dayNum;
        document.getElementById('slotsDayName').textContent  =
            (isToday ? "Aujourd'hui · " : '') +
            dayName.charAt(0).toUpperCase() + dayName.slice(1);
        document.getElementById('slotsFullDate').textContent = fullDate;

        const list = document.getElementById('slotsList');
        list.innerHTML = '';

        slots.forEach(slot => {
            const card = document.createElement('button');
            card.type  = 'button';
            card.className = 'group w-full flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/10 hover:bg-gold-400/10 hover:border-gold-400/50 transition-all duration-200 cursor-pointer text-left';

            const left = document.createElement('div');
            left.className = 'flex items-center space-x-3';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'w-10 h-10 rounded-xl bg-gold-400/10 border border-gold-400/20 flex items-center justify-center flex-shrink-0 group-hover:bg-gold-400/20 transition';
            iconWrap.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;

            const textWrap = document.createElement('div');
            const timeEl   = document.createElement('p');
            timeEl.className    = 'font-semibold text-white';
            timeEl.textContent  = `${slot.start} – ${slot.end}`;
            const labelEl       = document.createElement('p');
            labelEl.className   = 'text-xs text-gray-400 mt-0.5';
            labelEl.textContent = slot.tarif_label;
            textWrap.append(timeEl, labelEl);
            left.append(iconWrap, textWrap);

            const right    = document.createElement('div');
            right.className = 'flex items-center space-x-3';
            const priceEl  = document.createElement('span');
            if (slot.tarif_type === 'distance') {
                priceEl.className   = 'text-xs text-gray-500';
                priceEl.textContent = 'Prix selon distance';
            } else {
                priceEl.className   = 'text-sm font-bold text-gold-400';
                priceEl.textContent = parseFloat(slot.montant_estime).toFixed(2) + ' €';
            }
            const arrow = document.createElement('div');
            arrow.className = 'w-7 h-7 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-gold-400/20 transition';
            arrow.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400 group-hover:text-gold-400 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>`;
            right.append(priceEl, arrow);

            card.append(left, right);

            // Clic → ouvre le modal de confirmation
            card.addEventListener('click', () => openConfirmModal(slot, dateStr));

            list.appendChild(card);
        });

        show('slotsResult');
    }

    // ── Modal de confirmation ─────────────────────────────────────
    function openConfirmModal(slot, dateStr) {
        const dateObj  = new Date(dateStr + 'T00:00:00');
        const fullDate = dateObj.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

        // Remplir le modal
        document.getElementById('modalDate').textContent  = fullDate.charAt(0).toUpperCase() + fullDate.slice(1);
        document.getElementById('modalHours').textContent = `${slot.start} – ${slot.end}`;
        document.getElementById('modalTarif').textContent = slot.tarif_label;

        if (slot.tarif_type === 'distance') {
            document.getElementById('modalPrice').textContent = 'Prix calculé selon la distance';
            document.getElementById('modalPrice').className   = 'text-sm text-gray-400';
        } else {
            document.getElementById('modalPrice').textContent = parseFloat(slot.montant_estime).toFixed(2) + ' €';
            document.getElementById('modalPrice').className   = 'text-2xl font-bold text-gold-400';
        }

        // Lier le bouton de confirmation à l'URL de booking
        document.getElementById('modalConfirmBtn').onclick = () => {
            window.location.href = slot.booking_url;
        };

        // Afficher le modal
        document.getElementById('confirmModal').classList.remove('hidden');
        document.getElementById('confirmModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.getElementById('confirmModal').classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.getElementById('modalCancelBtn').addEventListener('click', closeConfirmModal);
    document.getElementById('modalOverlay').addEventListener('click', closeConfirmModal);

    // Fermer avec Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeConfirmModal();
    });

    // ── Navigation mois ───────────────────────────────────────────
    document.getElementById('prevMonth').addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 1) { currentMonth = 12; currentYear--; }
        selectedDate = null;
        allSlotsData = {};
        hide('slotsResult'); hide('slotsEmpty');
        show('slotsPlaceholder');
        loadMonth(currentYear, currentMonth);
    });

    document.getElementById('nextMonth').addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 12) { currentMonth = 1; currentYear++; }
        selectedDate = null;
        allSlotsData = {};
        hide('slotsResult'); hide('slotsEmpty');
        show('slotsPlaceholder');
        loadMonth(currentYear, currentMonth);
    });

    // ── Helpers ───────────────────────────────────────────────────
    function show(id) { document.getElementById(id)?.classList.remove('hidden'); }
    function hide(id) { document.getElementById(id)?.classList.add('hidden'); }
    function formatDate(d) {
        return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    }

    // ── Lancement ─────────────────────────────────────────────────
    init();

})();
</script>
@endpush