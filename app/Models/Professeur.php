<?php

namespace App\Models;

use Database\Factories\ProfesseurFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * Professeur : seul utilisateur de l'application en V1 (modèle d'authentification).
 *
 * @property int $id_prof
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string|null $photo
 * @property string $mdp
 * @property Carbon|null $email_verified_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['nom', 'prenom', 'email', 'photo', 'mdp'])]
#[Hidden(['mdp', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class Professeur extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<ProfesseurFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Clé primaire du dictionnaire de données.
     *
     * @var string
     */
    protected $primaryKey = 'id_prof';

    /**
     * Colonne du mot de passe (dictionnaire de données).
     *
     * @var string
     */
    protected $authPasswordName = 'mdp';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mdp' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /*public function matieres(){
        return this->hasMany(Matiere::class, "id_matiere");
    }*/
        
    /**
     * Clé étrangère utilisée par défaut dans les relations du professeur.
     *
     * Le package passkeys stocke le propriétaire dans une colonne `user_id`,
     * alors qu'Eloquent devinerait `professeur_id_prof`. Les autres tables
     * utilisent `id_prof` : toujours le préciser dans leurs relations.
     */
    public function getForeignKey(): string
    {
        return 'user_id';
    }

    /**
     * @return HasMany<Apprenant, $this>
     */
    public function apprenants(): HasMany
    {
        return $this->hasMany(Apprenant::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<Parcours, $this>
     */
    public function parcours(): HasMany
    {
        return $this->hasMany(Parcours::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<Matiere, $this>
     */
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<Metrique, $this>
     */
    public function metriques(): HasMany
    {
        return $this->hasMany(Metrique::class, 'id_prof', 'id_prof');
    }

    /**
     * @return HasMany<Seance, $this>
     */
    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'id_prof', 'id_prof');
    }

    public function getAuthPassword(): string
    {
        return $this->mdp;
    }
}
