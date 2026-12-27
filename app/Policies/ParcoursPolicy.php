<?php

namespace App\Policies;

use App\Models\Parcours;
use App\Models\Professeur;

/**
 * Un professeur ne gère que ses propres parcours.
 */
class ParcoursPolicy
{
    public function view(Professeur $professeur, Parcours $parcours): bool
    {
        return $this->estAuteur($professeur, $parcours);
    }

    public function update(Professeur $professeur, Parcours $parcours): bool
    {
        return $this->estAuteur($professeur, $parcours);
    }

    public function delete(Professeur $professeur, Parcours $parcours): bool
    {
        return $this->estAuteur($professeur, $parcours);
    }

    private function estAuteur(Professeur $professeur, Parcours $parcours): bool
    {
        return (int) $parcours->id_prof === (int) $professeur->id_prof;
    }
}
