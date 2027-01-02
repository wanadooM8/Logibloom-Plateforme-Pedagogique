<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotionRequest;
use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class NotionController extends Controller
{
    /**
     * Liste les notions des matières du professeur connecté.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('notions/index', [
            'notions' => Notion::with('matiere')
                ->whereRelation('matiere', 'id_prof', $request->user()->id_prof)
                ->orderBy('nom')
                ->get(),
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('notions/create', [
            'matieres' => $this->matieres($request),
        ]);
    }

    /**
     * Enregistre une nouvelle notion.
     */
    public function store(NotionRequest $request): RedirectResponse
    {
        Notion::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Notion ajoutée.']);

        return to_route('notions.index');
    }

    /**
     * Affiche le détail d'une notion.
     */
    public function show(Notion $notion): Response
    {
        Gate::authorize('view', $notion);

        return Inertia::render('notions/show', [
            'notions' => $notion->load('matiere'),
        ]);
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(Request $request, Notion $notion): Response
    {
        Gate::authorize('update', $notion);

        return Inertia::render('notions/edit', [
            'notions' => $notion->load('matiere'),
            'matieres' => $this->matieres($request),
        ]);
    }

    /**
     * Met à jour une notion.
     */
    public function update(NotionRequest $request, Notion $notion): RedirectResponse
    {
        Gate::authorize('update', $notion);

        $notion->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Notion modifiée.']);

        return to_route('notions.index');
    }

    /**
     * Supprime une notion, sauf si des données en dépendent.
     */
    public function destroy(Notion $notion): RedirectResponse
    {
        Gate::authorize('delete', $notion);

        if ($notion->sousNotions()->exists() || $notion->evaluations()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Cette notion est évaluée ou contient des sous-notions : elle ne peut pas être supprimée.',
            ]);

            return back();
        }

        $notion->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Notion supprimée.']);

        return to_route('notions.index');
    }

    /**
     * @return Collection<int, Matiere>
     */
    private function matieres(Request $request): Collection
    {
        return Matiere::query()
            ->where('id_prof', $request->user()->id_prof)
            ->orderBy('nom')
            ->get(['id_matiere', 'nom']);
    }
}
