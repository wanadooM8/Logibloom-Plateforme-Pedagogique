<?php

namespace App\Enums;

/**
 * Métriques de métacognition utilisées par un calcul (§ 6.3 de la Conception).
 * Elles sont exclues du score de leur pilier.
 */
enum Indicateur: string
{
    /** Confiance estimée avant l'exercice (0 à 100), pour le calibrage. */
    case Confiance = 'confiance';

    /** Nombre d'erreurs détectées, pour le TAS. */
    case ErreursDetectees = 'erreurs_detectees';

    /** Nombre d'erreurs suivies d'une stratégie alternative, pour le TAS. */
    case ErreursCorrigees = 'erreurs_corrigees';

    /** Minutes entre le début du blocage et la réorientation (vide : non résolu), pour le TLB. */
    case LatenceBlocage = 'latence_blocage';

    public function libelle(): string
    {
        return match ($this) {
            self::Confiance => 'Confiance estimée',
            self::ErreursDetectees => 'Erreurs détectées',
            self::ErreursCorrigees => 'Erreurs suivies d’une stratégie alternative',
            self::LatenceBlocage => 'Temps de latence du blocage',
        };
    }
}
