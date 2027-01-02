<?php

namespace App\Policies;

use App\Models\Notion;
use App\Models\Professeur;

/**
 * Un professeur n'accède qu'aux notions de ses propres matières.
 */
class NotionPolicy
{
    public function view(Professeur $professeur, Notion $notion): bool
    {
        return $this->possede($professeur, $notion);
    }

    public function update(Professeur $professeur, Notion $notion): bool
    {
        return $this->possede($professeur, $notion);
    }

    public function delete(Professeur $professeur, Notion $notion): bool
    {
        return $this->possede($professeur, $notion);
    }

    private function possede(Professeur $professeur, Notion $notion): bool
    {
        return $professeur->matieres()->whereKey($notion->matiere_id)->exists();
    }
}
