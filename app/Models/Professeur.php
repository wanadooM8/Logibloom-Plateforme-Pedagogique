<?php

namespace App\Models;

use Database\Factories\ProfesseurFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Professeur extends Authenticatable
{
    /** @use HasFactory<ProfesseurFactory> */
    use HasFactory;

    protected $table = 'professeurs';

    protected $primaryKey = 'id_prof';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'mots_de_passe',
    ];

    protected $hidden = [
        'mots_de_passe',
    ];

    protected function casts(): array
    {
        return [
            'mots_de_passe' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'mots_de_passe';
    }
}
