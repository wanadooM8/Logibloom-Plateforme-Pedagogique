/** Types partagés par les pages Métriques. */

export type Metrique = {
    id_metrique: number;
    nom: string;
    description: string | null;
    pilier_cognitif: string;
    /** Rempli si la métrique sert à un calcul (calibrage, TAS, TLB). */
    indicateur: string | null;
    evaluations_count: number;
};

export type OptionIndicateur = { valeur: string; libelle: string };

/** Options communes aux formulaires de création et de modification. */
export type OptionsFormulaireMetrique = {
    piliers: string[];
    indicateurs: OptionIndicateur[];
    /** Indicateurs déjà portés par une autre métrique du professeur. */
    indicateursUtilises: string[];
};

/** Pilier imposé quand un indicateur est choisi. */
export const PILIER_INDICATEUR = 'Métacognition';
