<?php

namespace App\Http\Controllers;

use App\Enums\Pilier;
use App\Http\Requests\MetriqueRequest;
use App\Models\Metrique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MetriqueController extends Controller
{
    /**
     * Métriques du professeur, regroupées par pilier, filtrées par nom et par pilier.
     */
    public function index(Request $request): Response
    {
        $professeur = $request->user();
        $recherche = trim((string) $request->string('search'));
        $pilier = Pilier::tryFrom((string) $request->query('pilier'));

        return Inertia::render('metriques/Index', [
            'metriques' => Metrique::listePourProfesseur($professeur, $recherche, $pilier),
            'total' => $professeur->metriques()->count(),
            'piliers' => array_map(fn (Pilier $item) => $item->value, Pilier::cases()),
            'filters' => [
                'search' => $recherche,
                'pilier' => $pilier?->value,
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('metriques/Create', Metrique::optionsFormulaire($request->user()));
    }

    public function store(MetriqueRequest $request): RedirectResponse
    {
        $request->user()->metriques()->create($request->attributsMetrique());

        return to_route('metriques.index')->with('success', 'Métrique créée avec succès.');
    }

    public function edit(Request $request, Metrique $metrique): Response
    {
        Gate::authorize('update', $metrique);

        return Inertia::render('metriques/Edit', [
            'metrique' => $metrique->loadCount('evaluations')
                ->only(['id_metrique', 'nom', 'description', 'pilier_cognitif', 'indicateur', 'evaluations_count']),
            ...Metrique::optionsFormulaire($request->user(), $metrique->id_metrique),
        ]);
    }

    public function update(MetriqueRequest $request, Metrique $metrique): RedirectResponse
    {
        Gate::authorize('update', $metrique);

        $metrique->update($request->attributsMetrique());

        return to_route('metriques.index')->with('success', 'Métrique mise à jour avec succès.');
    }

    /**
     * Les évaluations de la métrique sont supprimées en cascade par la base.
     */
    public function destroy(Metrique $metrique): RedirectResponse
    {
        Gate::authorize('delete', $metrique);

        $metrique->delete();

        return to_route('metriques.index')->with('success', 'Métrique supprimée avec succès.');
    }
}
