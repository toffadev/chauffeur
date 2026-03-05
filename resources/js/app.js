import './bootstrap';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import listPlugin from '@fullcalendar/list';
import frLocale from '@fullcalendar/core/locales/fr';

// On les expose globalement pour les utiliser dans les vues Blade
window.FullCalendar = { Calendar, dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin, frLocale };