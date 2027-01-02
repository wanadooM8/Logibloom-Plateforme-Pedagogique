/** Types et utilitaires des responsables légaux, saisis avec la fiche de l'apprenant. */

export type ResponsableLegal = {
    id_parent: number;
    nom: string;
    prenom: string;
    email: string;
    telephone: string;
};

/** Ligne du formulaire : sans identifiant tant que la fiche n'est pas enregistrée. */
export type SaisieResponsable = Omit<ResponsableLegal, 'id_parent'> & {
    id_parent: number | null;
};

/** Même limite que la validation côté serveur. */
export const MAX_RESPONSABLES = 10;

export function nouveauResponsable(): SaisieResponsable {
    return { id_parent: null, nom: '', prenom: '', email: '', telephone: '' };
}

export function versSaisie(responsable: ResponsableLegal): SaisieResponsable {
    const { id_parent, nom, prenom, email, telephone } = responsable;

    return { id_parent, nom, prenom, email, telephone };
}
