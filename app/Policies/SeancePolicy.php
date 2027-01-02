<?php

namespace App\Policies;

use App\Models\Professeur;
use App\Models\Seance;

/**
 * Un professeur ne voit et ne modifie que ses propres séances.
 */
class SeancePolicy
{
    public function view(Professeur $professeur, Seance $seance): bool
    {
        return $this->estAuteur($professeur, $seance);
    }

    public function update(Professeur $professeur, Seance $seance): bool
    {
        return $this->estAuteur($professeur, $seance);
    }

    public function delete(Professeur $professeur, Seance $seance): bool
    {
        return $this->estAuteur($professeur, $seance);
    }

    private function estAuteur(Professeur $professeur, Seance $seance): bool
    {
        return (int) $seance->id_prof === (int) $professeur->id_prof;
    }
}
