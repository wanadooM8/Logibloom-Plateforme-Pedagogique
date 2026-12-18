<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeanceRequest;
use App\Models\Seance;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SeanceController extends Controller
{
    /**
     * Liste paginée ou semaine des séances, filtrées par état et par recherche.
     */
    public function index(Request $request): Response
    {
        $professeur = $request->user();
        $recherche = trim((string) $request->string('search'));
        $etat = in_array($request->query('etat'), Seance::ETATS, true) ? $request->query('etat') : null;
        $vue = $request->query('vue') === 'semaine' ? 'semaine' : 'liste';
        $lundi = $this->lundi($request->query('semaine'));

        return Inertia::render('seances/Index', [
            'seances' => $vue === 'liste'
                ? Seance::pagePourProfesseur($professeur, $recherche, $etat)
                : null,
            'semaine' => $vue === 'semaine'
                ? Seance::semainePourProfesseur($professeur, $lundi, $recherche, $etat)
                : null,
            'compteurs' => Seance::compteursParEtat($professeur, $recherche),
            'total' => $professeur->seances()->count(),
            'aDesApprenants' => $professeur->apprenants()->exists(),
            'filters' => [
                'search' => $recherche,
                'etat' => $etat,
                'vue' => $vue,
                'semaine' => $lundi->toDateString(),
            ],
        ]);
    }

    /**
     * Lundi de la semaine demandée (AAAA-MM-JJ), ou de la semaine en cours.
     */
    private function lundi(mixed $date): CarbonInterface
    {
        $jour = is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
            ? CarbonImmutable::createFromFormat('Y-m-d', $date, Seance::FUSEAU)
            : now(Seance::FUSEAU);

        return $jour->startOfWeek(CarbonInterface::MONDAY)->startOfDay();
    }

    public function create(Request $request): Response
    {
        return Inertia::render('seances/Create', Seance::optionsFormulaire($request->user()));
    }

    public function store(SeanceRequest $request): RedirectResponse
    {
        $seance = $request->user()->seances()->make();
        $seance->enregistrer($request->attributsSeance(), $request->apprenantIds(), $request->coefficientParNotion());

        return to_route('seances.show', $seance)->with('success', 'Séance créée avec succès.');
    }

    public function show(Seance $seance): Response
    {
        Gate::authorize('view', $seance);

        return Inertia::render('seances/Show', [
            'seance' => $seance->chargerPourConsultation(),
        ]);
    }

    public function edit(Request $request, Seance $seance): Response
    {
        Gate::authorize('update', $seance);

        return Inertia::render('seances/Edit', [
            'seance' => $seance->chargerPourEdition(),
            ...Seance::optionsFormulaire($request->user()),
        ]);
    }

    public function update(SeanceRequest $request, Seance $seance): RedirectResponse
    {
        Gate::authorize('update', $seance);

        $seance->enregistrer($request->attributsSeance(), $request->apprenantIds(), $request->coefficientParNotion());

        return to_route('seances.show', $seance)->with('success', 'Séance mise à jour avec succès.');
    }

    /**
     * Les participations et évaluations sont supprimées en cascade par la base.
     */
    public function destroy(Seance $seance): RedirectResponse
    {
        Gate::authorize('delete', $seance);

        $seance->delete();

        return to_route('seances.index')->with('success', 'Séance supprimée avec succès.');
    }
}
