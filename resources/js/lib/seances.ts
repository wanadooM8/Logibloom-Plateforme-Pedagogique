/** Types et utilitaires partagés par les pages Séances. */

export type ApprenantResume = {
    id_appr: number;
    nom: string;
    prenom: string;
    niveau: string;
};

export type ParcoursResume = {
    id_parcours: number;
    nom: string;
    niveau: string;
};

export type MatiereResume = {
    id_matiere: number;
    nom: string;
    parcours?: ParcoursResume[];
};

export type NotionSeance = {
    id_notion: number;
    nom: string;
    id_matiere: number;
    matiere: MatiereResume | null;
};

/** Calculé par le serveur (Seance::etat) : même règle que les filtres. */
export type EtatSeance = 'prevue' | 'a_evaluer' | 'terminee';

export type SeanceResume = {
    id_seance: number;
    titre: string;
    /** Format « AAAA-MM-JJTHH:MM », sans fuseau : l'heure saisie par le professeur. */
    date_debut: string;
    duree: number;
    etat: EtatSeance;
    apprenants: ApprenantResume[];
    notions: NotionSeance[];
    notes_attendues_count: number;
    notes_manquantes_count: number;
    metriques_count: number;
};

export type EvaluationNotion = {
    id_appr: number;
    id_notion: number;
    note: string | null;
    max_note: string;
    coef: number;
};

export type EvaluationMetrique = {
    id_appr: number;
    id_metrique: number;
    note: string | null;
    max_note: string;
    metrique: { id_metrique: number; nom: string; pilier_cognitif: string };
};

export type SeanceDetail = SeanceResume & {
    evaluations_notions: EvaluationNotion[];
    evaluations_metriques: EvaluationMetrique[];
};

export const libellesEtat: Record<EtatSeance, string> = {
    prevue: 'Prévue',
    a_evaluer: 'À évaluer',
    terminee: 'Terminée',
};

/** Libellés au pluriel, pour les filtres. */
export const libellesEtatPluriel: Record<EtatSeance, string> = {
    prevue: 'Prévues',
    a_evaluer: 'À évaluer',
    terminee: 'Terminées',
};

export function dateSeance(seance: Pick<SeanceResume, 'date_debut'>): Date {
    return new Date(seance.date_debut);
}

/** « 45 min », « 1 h », « 1 h 30 ». */
export function formaterDuree(minutes: number): string {
    if (minutes < 60) {
        return `${minutes} min`;
    }

    const heures = Math.floor(minutes / 60);
    const reste = minutes % 60;

    return reste
        ? `${heures} h ${String(reste).padStart(2, '0')}`
        : `${heures} h`;
}

/** « 17h », « 17h30 ». */
export function formaterHeure(date: Date): string {
    const minutes = date.getMinutes();

    return `${date.getHours()}h${minutes ? String(minutes).padStart(2, '0') : ''}`;
}

/** « Mercredi 7 octobre » (avec l'année si ce n'est pas l'année en cours). */
export function formaterDateLongue(date: Date): string {
    const texte = new Intl.DateTimeFormat('fr-FR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year:
            date.getFullYear() === new Date().getFullYear()
                ? undefined
                : 'numeric',
    }).format(date);

    return texte.charAt(0).toUpperCase() + texte.slice(1);
}

/** « Dim. sept. » */
export function formaterJourMoisCourt(date: Date): string {
    const jour = new Intl.DateTimeFormat('fr-FR', { weekday: 'short' }).format(
        date,
    );
    const mois = new Intl.DateTimeFormat('fr-FR', { month: 'short' }).format(
        date,
    );

    return `${jour.charAt(0).toUpperCase()}${jour.slice(1)} ${mois}`;
}

export function nomApprenant(apprenant: ApprenantResume): string {
    return `${apprenant.prenom} ${apprenant.nom}`;
}

export function nomsApprenants(apprenants: ApprenantResume[]): string {
    if (apprenants.length === 0) {
        return 'Aucun apprenant';
    }

    const noms = apprenants.map(nomApprenant);

    return noms.length === 1
        ? noms[0]
        : `${noms.slice(0, -1).join(', ')} et ${noms.at(-1)}`;
}

/**
 * Coefficient d'une notion dans la séance. Il est enregistré par apprenant :
 * on garde le plus fréquent (normalement le même pour tous).
 */
export function coefficientNotion(
    evaluations: Array<Pick<EvaluationNotion, 'id_notion' | 'coef'>>,
    idNotion: number,
): number {
    const occurrences = new Map<number, number>();

    for (const evaluation of evaluations) {
        if (evaluation.id_notion === idNotion) {
            occurrences.set(
                evaluation.coef,
                (occurrences.get(evaluation.coef) ?? 0) + 1,
            );
        }
    }

    return [...occurrences.entries()].sort((a, b) => b[1] - a[1])[0]?.[0] ?? 1;
}

/** Matières distinctes des notions de la séance. */
export function matieresSeance(
    seance: Pick<SeanceResume, 'notions'>,
): MatiereResume[] {
    const matieres = new Map<number, MatiereResume>();

    for (const notion of seance.notions) {
        if (notion.matiere) {
            matieres.set(notion.matiere.id_matiere, notion.matiere);
        }
    }

    return [...matieres.values()];
}

/** Clé « AAAA-MM-JJ » en heure locale. */
export function cleJour(date: Date): string {
    return [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');
}

/** Note ramenée sur 20. */
export function surVingt(note: string | number, max: string | number): number {
    return (Number(note) / Number(max || 20)) * 20;
}

export function formaterNote(valeur: number): string {
    return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 1 }).format(
        valeur,
    );
}

export type Acquisition =
    | 'acquise'
    | 'en_cours'
    | 'non_acquise'
    | 'non_travaillee';

/** Seuils sur 20 : 14 et plus acquise, de 10 à 14 en cours, moins de 10 non acquise. */
export function acquisition(note: string | null, max: string): Acquisition {
    if (note === null) {
        return 'non_travaillee';
    }

    const valeur = surVingt(note, max);

    if (valeur >= 14) {
        return 'acquise';
    }

    return valeur >= 10 ? 'en_cours' : 'non_acquise';
}

/** Classes partagées pour garder les pages Séances homogènes en clair comme en sombre. */
export const styles = {
    /** Lien qui a l'apparence d'un bouton (à combiner avec une variante ci-dessous). */
    lien: 'inline-flex h-10 items-center justify-center gap-2 rounded-lg px-4 text-sm font-semibold whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lb-focus',
    carte: 'rounded-xl border border-lb-divider bg-lb-surface shadow-sm',
    boutonPrincipal:
        'bg-lb-primary text-lb-on-primary shadow-sm hover:bg-lb-primary-hover hover:text-lb-on-primary',
    boutonSecondaire:
        'border-2 border-lb-primary bg-lb-surface text-lb-primary hover:bg-lb-primary-soft hover:text-lb-primary',
    boutonTexte:
        'text-lb-primary hover:bg-lb-primary-soft hover:text-lb-primary',
    boutonDanger: 'text-lb-error hover:bg-lb-error-bg hover:text-lb-error',
    boutonIcone:
        'inline-flex size-9 items-center justify-center rounded-md text-lb-muted transition-colors hover:bg-lb-primary-soft hover:text-lb-primary focus-visible:outline-2 focus-visible:outline-lb-primary',
    champ: 'h-11 w-full rounded-lg border border-lb-border bg-lb-surface px-3 text-sm text-lb-text placeholder:text-lb-muted focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-lb-primary',
    pastille:
        'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors',
    pastilleActive: 'border-lb-primary bg-lb-primary-soft text-lb-primary',
    pastilleInactive:
        'border-lb-border bg-lb-surface text-lb-text hover:bg-lb-primary-soft/60',
} as const;
