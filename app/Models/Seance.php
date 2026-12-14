<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $primaryKey = 'id_seance';

    protected $fillable = [
        'titre',
        'date_debut',
        'duree',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
        ];
    }
}
