<?php

namespace App\Enums;

/**
 * Cause invoquée par l'élève pour expliquer sa réussite ou son échec sur une notion.
 */
enum AttributionCausale: string
{
    case Interne = 'interne';
    case Externe = 'externe';
    case Effort = 'effort';
    case Chance = 'chance';
}
