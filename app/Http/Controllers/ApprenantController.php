<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Un professeur ne voit et ne modifie que ses propres apprenants :
 * toutes les requêtes passent par la relation $professeur->apprenants().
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

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'prenom' => 'required|string|max:50',
            'nom' => 'required|string|max:50',
            'niveau' => 'required|string|max:10',
            'date_naiss' => 'required|date|before:today',
            'accord_donnees' => 'required|boolean',
            'methode_profil' => 'nullable|in:DISC,Ennéagramme',
            'type_profil' => 'nullable|required_with:methode_profil|string|max:15',
            'descriptif' => 'nullable|string|max:150',
        ]);

        $methode = $data['methode_profil'] ?? null;

        $request->user()->apprenants()->create([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'niveau' => $data['niveau'],
            'date_naiss' => $data['date_naiss'],
            'descriptif' => $data['descriptif'] ?? null,
            'accord_donnees' => $data['accord_donnees'],
            'disc' => $methode === 'DISC' ? $data['type_profil'] : null,
            'enneagramme' => $methode === 'Ennéagramme' ? $data['type_profil'] : null,
        ]);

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

    public function update(Request $request, string $id): RedirectResponse
    {
        $apprenant = $this->apprenantDuProfesseur($request, $id);

        $apprenant->update($request->validate([
            'nom' => 'sometimes|required|string|max:50',
            'prenom' => 'sometimes|required|string|max:50',
            'date_naiss' => 'sometimes|required|date|before:today',
            'niveau' => 'sometimes|required|string|max:10',
            'descriptif' => 'nullable|string|max:150',
            'accord_donnees' => 'sometimes|required|boolean',
            'enneagramme' => 'nullable|string|max:15',
            'disc' => 'nullable|string|max:15',
        ]));

        return to_route('apprenants.show', $apprenant);
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->apprenantDuProfesseur($request, $id)->delete();

        return to_route('apprenants.index');
    }

    /**
     * Apprenant du professeur connecté, ou 404 s'il appartient à un autre professeur.
     */
    private function apprenantDuProfesseur(Request $request, string $id): Apprenant
    {
        return $request->user()->apprenants()->findOrFail($id);
    }
}
