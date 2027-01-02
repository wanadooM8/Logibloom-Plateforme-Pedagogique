<?php

namespace App\Enums;

/**
 * Les cinq piliers cognitifs : chaque métrique est rattachée à un seul pilier.
 */
enum Pilier: string
{
    case Memorisation = 'Mémorisation';
    case Logique = 'Logique';
    case Comprehension = 'Compréhension';
    case Metacognition = 'Métacognition';
    case EspritCritique = 'Esprit critique';
}
