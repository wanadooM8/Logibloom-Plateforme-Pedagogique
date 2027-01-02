/** Types et utilitaires partagés par les pages Parcours. */

export type MatiereParcours = {
    id_matiere: number;
    nom: string;
    description?: string | null;
    notions?: NotionParcours[];
};

export type NotionParcours = {
    id_notion: number;
    nom: string;
    description?: string | null;
    coef_progression: number;
};

export type ParcoursItem = {
    id_parcours: number;
    nom: string;
    niveau: string;
    description?: string | null;
    matieres?: MatiereParcours[];
    notions_count?: number;
    en_cours_count?: number;
    a_venir_count?: number;
    termines_count?: number;
};

export type ParcoursDetail = {
    id_parcours: number;
    nom: string;
    niveau: string;
    description: string | null;
    matieres: MatiereParcours[];
};

export type EffectifsParcours = {
    total: number;
    en_cours: number;
    a_venir: number;
    termines: number;
};

export function selectionnerMatieres(
    matieres: MatiereParcours[],
    idsSelectionnes: number[],
): MatiereParcours[] {
    const ids = new Set(idsSelectionnes);

    return matieres.filter((matiere) => ids.has(matiere.id_matiere));
}

export function coefficientsParcours(
    matieres: MatiereParcours[],
): Record<number, number> {
    const coefficients: Record<number, number> = {};

    for (const matiere of matieres) {
        for (const notion of matiere.notions ?? []) {
            coefficients[notion.id_notion] = notion.coef_progression;
        }
    }

    return coefficients;
}
