import type { User } from '@/types';

export type IdentiteProfesseur = {
    prenom: string;
    nomComplet: string;
    photo?: string | null;
};

/** Prénom, nom complet et photo du professeur connecté, avec repli sur l'e-mail. */
export function identiteProfesseur(user: User): IdentiteProfesseur {
    const prenom = typeof user.prenom === 'string' ? user.prenom.trim() : '';
    const nom = typeof user.nom === 'string' ? user.nom.trim() : '';
    const nomComplet =
        [prenom, nom].filter(Boolean).join(' ') || user.name || user.email;
    const photo =
        typeof user.photo === 'string' && user.photo !== ''
            ? user.photo
            : user.avatar;

    return { prenom: prenom || nomComplet, nomComplet, photo };
}
