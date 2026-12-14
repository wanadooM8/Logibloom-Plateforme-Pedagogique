/**
 * Message affiché quand le serveur répond autrement que par des erreurs de
 * validation (critère « qualité des messages d'erreur » : dire quoi faire).
 */
export function httpErrorMessage(status: number): string {
    switch (status) {
        case 419:
            return 'Votre session a expiré. Rechargez la page puis réessayez.';
        case 429:
            return 'Trop de tentatives. Patientez une minute avant de réessayer.';
        default:
            return 'Le service est momentanément indisponible. Réessayez dans quelques instants.';
    }
}

export const networkErrorMessage =
    'Connexion au serveur impossible. Vérifiez votre accès à Internet puis réessayez.';
