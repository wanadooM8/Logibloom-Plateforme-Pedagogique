<?php

namespace App\Services;

use App\Enums\Pilier;
use App\Models\Apprenant;
use App\Models\EvaluerM;

class ScorePilierService
{
    private const ECHELLE = 20;

    /**
     * @return array<string, float|null>
     */
    public function calculerPourApprenant(Apprenant $apprenant): array
    {
        $scores = array_fill_keys(
            array_map(fn (Pilier $pilier) => $pilier->value, Pilier::cases()),
            null,
        );

        $aggregats = EvaluerM::query()
            ->join('metriques', 'evaluer_m.id_metrique', '=', 'metriques.id_metrique')
            ->where('evaluer_m.id_appr', $apprenant->id_appr)
            ->whereNull('metriques.indicateur')
            ->whereNotNull('evaluer_m.note')
            ->where('evaluer_m.max_note', '>', 0)
            ->where('evaluer_m.coef', '>', 0)
            ->selectRaw(
                'metriques.pilier_cognitif as pilier, (SUM(evaluer_m.note * evaluer_m.coef) / SUM(evaluer_m.coef)) / ? * 100 as score',
                [self::ECHELLE],
            )
            ->groupBy('metriques.pilier_cognitif')
            ->toBase()
            ->get();

        foreach ($aggregats as $aggregat) {
            $scores[$aggregat->pilier] = round((float) $aggregat->score, 1);
        }

        return $scores;
    }
}
