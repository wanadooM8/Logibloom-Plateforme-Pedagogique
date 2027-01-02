<?php

namespace App\Services;

use InvalidArgumentException;

class MoyenneMobileService
{
    /**
     * Calcule les moyennes des notes fournies dans l'ordre chronologique, de la plus ancienne à la plus récente.
     *
     * @param  list<int|float|string>  $notes
     * @return list<float>
     */
    public function calculer(array $notes, int $fenetre = 3): array
    {
        if ($fenetre < 3 || $fenetre > 5) {
            throw new InvalidArgumentException('La fenêtre doit être comprise entre 3 et 5 séances.');
        }

        $notesNumeriques = [];

        foreach ($notes as $note) {
            if (! is_numeric($note)) {
                throw new InvalidArgumentException('Chaque note doit être une valeur numérique.');
            }

            $noteNumerique = (float) $note;

            if (! is_finite($noteNumerique)) {
                throw new InvalidArgumentException('Chaque note doit être une valeur numérique finie.');
            }

            $notesNumeriques[] = $noteNumerique;
        }

        $moyennes = [];

        foreach ($notesNumeriques as $index => $note) {
            $debut = max(0, $index - $fenetre + 1);
            $notesDeLaFenetre = array_slice($notesNumeriques, $debut, $index - $debut + 1);
            $moyennes[] = array_sum($notesDeLaFenetre) / count($notesDeLaFenetre);
        }

        return $moyennes;
    }
}
