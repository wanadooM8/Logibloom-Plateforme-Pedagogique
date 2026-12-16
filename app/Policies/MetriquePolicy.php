<?php

namespace App\Policies;

use App\Models\Metrique;
use App\Models\Professeur;

/**
 * Un professeur ne gère que ses propres métriques.
 */
class MetriquePolicy
{
    public function update(Professeur $professeur, Metrique $metrique): bool
    {
        return $this->estAuteur($professeur, $metrique);
    }

    public function delete(Professeur $professeur, Metrique $metrique): bool
    {
        return $this->estAuteur($professeur, $metrique);
    }

    private function estAuteur(Professeur $professeur, Metrique $metrique): bool
    {
        return (int) $metrique->id_prof === (int) $professeur->id_prof;
    }
}
