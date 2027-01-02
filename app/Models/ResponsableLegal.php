<?php

namespace App\Models;

use App\Models\Concerns\CompteFutur;
use Database\Factories\ResponsableLegalFactory;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Responsable légal d'un apprenant (un apprenant peut en avoir plusieurs, supprimés avec lui).
 * En V1, c'est une donnée et non un utilisateur : `mdp` reste vide.
 *
 * @property int $id_parent
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $telephone
 * @property string|null $mdp
 * @property int $id_appr
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nom', 'prenom', 'email', 'telephone', 'mdp', 'id_appr'])]
#[Hidden(['mdp'])]
class ResponsableLegal extends Model implements Authenticatable
{
    /** @use HasFactory<ResponsableLegalFactory> */
    use CompteFutur, HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'responsables_legaux';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_parent';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mdp' => 'hashed',
        ];
    }

    /**
     * @return BelongsTo<Apprenant, $this>
     */
    public function apprenant(): BelongsTo
    {
        return $this->belongsTo(Apprenant::class, 'id_appr', 'id_appr');
    }
}
