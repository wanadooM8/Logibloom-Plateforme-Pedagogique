<?php

namespace App\Models;

use Database\Factories\ParcoursFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * Groupement de matières (table d'association `contenir`).
 *
 * @property int $id_parcours
 * @property string $nom
 * @property string $niveau
 * @property string|null $description
 * @property int $id_prof
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nom', 'niveau', 'description', 'id_prof'])]
class Parcours extends Model
{
    /** @use HasFactory<ParcoursFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'parcours';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_parcours';

    /**
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'id_prof', 'id_prof');
    }

    /**
     * @return BelongsToMany<Matiere, $this>
     */
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'contenir', 'id_parcours', 'id_matiere')->withTimestamps();
    }

    public static function pourProfesseur(int $idProfesseur)
    {
        return static::query()->where('id_prof', $idProfesseur);
    }
}
