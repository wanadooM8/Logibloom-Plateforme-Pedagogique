<?php

namespace App\Models;

use Database\Factories\GraphiqueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * Graphique enregistré pour un ou plusieurs apprenants (table d'association `concerner`).
 *
 * @property int $id_graphique
 * @property array<string, mixed> $parametres_json
 * @property int $type 1 : ligne, 2 : radar, 3 : barres, 4 : nuage.
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $ended_at
 */
#[Fillable(['parametres_json', 'type', 'ended_at'])]
class Graphique extends Model
{
    /** @use HasFactory<GraphiqueFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_graphique';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'parametres_json' => 'array',
            'type' => 'integer',
            'ended_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsToMany<Apprenant, $this>
     */
    public function apprenants(): BelongsToMany
    {
        return $this->belongsToMany(Apprenant::class, 'concerner', 'id_graphique', 'id_appr')->withTimestamps();
    }
}
