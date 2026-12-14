<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Modèle dont la clé primaire est composée de plusieurs colonnes (EVALUERN, EVALUERM).
 *
 * Eloquent ne gère qu'une colonne de clé : ce trait cible la bonne ligne lors des
 * mises à jour, suppressions et rechargements. Pour retrouver une ligne, utiliser
 * `where([...])` ou `updateOrCreate([...])` avec toutes les colonnes de la clé, jamais `find()`.
 */
trait HasCompositeKey
{
    /**
     * Colonnes qui forment la clé primaire.
     *
     * @return list<string>
     */
    abstract public function compositeKey(): array;

    public function getIncrementing(): bool
    {
        return false;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    protected function setKeysForSaveQuery($query): Builder
    {
        foreach ($this->compositeKey() as $column) {
            $query->where($column, $this->getOriginal($column) ?? $this->getAttribute($column));
        }

        return $query;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    protected function setKeysForSelectQuery($query): Builder
    {
        return $this->setKeysForSaveQuery($query);
    }
}
