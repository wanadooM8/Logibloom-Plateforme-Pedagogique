<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notion extends Model
{
    protected $primaryKey = 'id_notion';

    protected $fillable = [
        'nom',
        'description',
        'coef_progression',
        'commentaire',
        'matiere_id',
        'notion_id',
    ];

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id', 'id_matiere');
    }
}
