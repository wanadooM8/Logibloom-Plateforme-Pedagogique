<?php

namespace App\Models\Concerns;

use Illuminate\Auth\Authenticatable;

/**
 * Prépare un modèle à avoir son propre compte (hors V1) : son mot de passe est dans `mdp`.
 *
 * Tant que `mdp` est vide, la connexion est refusée. Pour ouvrir les comptes, il restera à
 * déclarer un guard et un provider dans `config/auth.php`, et à créer le parcours d'activation.
 */
trait CompteFutur
{
    use Authenticatable;

    public function getAuthPasswordName(): string
    {
        return 'mdp';
    }

    /**
     * Pas de « se souvenir de moi » : la table n'a pas encore de colonne `remember_token`.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }
}
