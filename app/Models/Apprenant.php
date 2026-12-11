<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Database\Factories\ApprenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

/**
 * @property int $id_appr
 * @property string $nom
 * @property string $prenom
 * @property string $date_naiss
 * @property string $niveau
 * @property string $descriptif
 * @property bool $accord_donnees
 * @property string|null $enneagramme
 * @property string|null $disc
 * @property string|null $mdp
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nom', 'prenom', 'date_naiss', 'niveau', 'descriptif', 'accord_donnees', 'enneagramme', 'disc', 'mdp'])]
#[Hidden(['mdp'])]
class Apprenant extends Model
{
    /** @use HasFactory<ApprenantFactory> */
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_appr';

    protected function casts(): array
    {
        return [
            'date_naiss' => 'date',
            'accord_donnees' => 'boolean',
        ];
    }
}
