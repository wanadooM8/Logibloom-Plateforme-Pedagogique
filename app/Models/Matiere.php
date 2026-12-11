<?php

namespace App\Models;

use Database\Factories\MatiereFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    /** @use HasFactory<MatiereFactory> */
    use HasFactory;

    protected $primaryKey = 'id_matiere';

    protected $fillable = ['nom', 'description', 'etat', 'date_debut',
        'estimation_duree', 'ended_at', 'id_prof', 'id_appr'];

    public function professeur()
    {
        return $this->belongsTo(Professeur::class, 'id_prof', 'id_prof');
    }
}
