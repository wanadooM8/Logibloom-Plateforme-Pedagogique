<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprenantRequest;
use App\Models\Apprenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Un professeur ne voit et ne modifie que ses propres apprenants :
 * toutes les requêtes passent par la relation $professeur->apprenants().
 * Les responsables légaux sont gérés avec la fiche de leur apprenant.
 */
class ApprenantController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('apprenants/index', [
            'apprenants' => $request->user()->apprenants()->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('apprenants/create');
    }

    public function store(ApprenantRequest $request): RedirectResponse
    {
        $request->user()->apprenants()->make()
            ->enregistrer($request->attributsApprenant(), $request->responsables());

        return $request->boolean('inscrire_un_autre')
            ? to_route('apprenants.create')
            : to_route('apprenants.index');
    }

    public function show(Request $request, string $id): Response
    {
        return Inertia::render('apprenants/show', [
            'apprenant' => $this->apprenantDuProfesseur($request, $id),
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        return Inertia::render('apprenants/edit', [
            'apprenant' => $this->apprenantDuProfesseur($request, $id),
        ]);
    }

    public function update(ApprenantRequest $request): RedirectResponse
    {
        $apprenant = $request->apprenant();
        $apprenant->enregistrer($request->attributsApprenant(), $request->responsables());

        return to_route('apprenants.show', $apprenant);
    }

    /**
     * Les responsables légaux sont supprimés en cascade par la base.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->apprenantDuProfesseur($request, $id)->delete();

        return to_route('apprenants.index');
    }

    /**
     * Apprenant du professeur connecté, avec ses responsables, ou 404 s'il appartient à un autre professeur.
     */
    private function apprenantDuProfesseur(Request $request, string $id): Apprenant
    {
        return $request->user()->apprenants()->with('responsablesLegaux')->findOrFail($id);
    }
}
