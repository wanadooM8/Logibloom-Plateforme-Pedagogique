<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'Matieres';

    protected $primaryKey = 'id_matiere';

    protected $fillable = ['nom', 'description', 'etat', 'created_at', 'updated_at', 'ended_at'];

    public function professeur()
    {
        return this->belongsTo(Professeur::class, 'id_prof');
    }
}
