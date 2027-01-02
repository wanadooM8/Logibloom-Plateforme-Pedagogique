import BookOpen from '@lucide/svelte/icons/book-open';
import CalendarDays from '@lucide/svelte/icons/calendar-days';
import Gauge from '@lucide/svelte/icons/gauge';
import House from '@lucide/svelte/icons/house';
import Route from '@lucide/svelte/icons/route';
import UsersRound from '@lucide/svelte/icons/users-round';
import { dashboard as accueil } from '@/routes/professeur';
import type { NavItem } from '@/types';

/** Sections principales : barre latérale (bureau) et barre d'onglets (mobile). */
export const sectionsPrincipales: NavItem[] = [
    { title: 'Accueil', href: accueil(), icon: House },
    { title: 'Apprenants', href: '/apprenants', icon: UsersRound },
    { title: 'Séances', href: '/seances', icon: CalendarDays },
];

/** Sections secondaires : regroupées dans « Plus » sur mobile. */
export const sectionsSecondaires: NavItem[] = [
    { title: 'Parcours', href: '/parcours', icon: Route },
    { title: 'Notions', href: '/notions', icon: BookOpen },
    { title: 'Métriques', href: '/metriques', icon: Gauge },
];
