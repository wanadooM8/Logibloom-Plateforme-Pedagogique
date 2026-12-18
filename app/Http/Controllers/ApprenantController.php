<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApprenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $apprenants = Apprenant::all();
        return Inertia::render('apprenants/index', [
            'apprenants' => $apprenants,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return Inertia::render('apprenants/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'prenom'             => 'required|string|max:255',
            'nom'                => 'required|string|max:255',
            'niveau'             => 'required|string|max:255',
            'date_naiss'         => 'required|date|before:today',
            'accord_donnees' => 'required|in:oui',
            'methode_profil'     => 'nullable|in:DISC,Ennéagramme',
            'type_profil'        => 'nullable|string|max:255',
            'descriptif'         => 'nullable|string|max:255',
        ]);

        Apprenant::create([
            'nom'            => $data['nom'],
            'prenom'         => $data['prenom'],
            'niveau'         => $data['niveau'],
            'date_naiss'     => $data['date_naiss'],
            'descriptif'     => $data['descriptif'] ?? '',
            'accord_donnees' => true,
            'disc'           => $data['methode_profil'] === 'DISC' ? $data['type_profil'] : null,
            'enneagramme'    => $data['methode_profil'] === 'Ennéagramme' ? $data['type_profil'] : null,
        ]);

        return $request->boolean('inscrire_un_autre')
            ? redirect()->route('apprenants.create')
            : redirect()->route('apprenants.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Inertia::render('apprenants/show', [
            'apprenant' => Apprenant::findOrFail($id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return Inertia::render('apprenants/edit', [
            'apprenant' => Apprenant::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $apprenant = Apprenant::findOrFail($id);
        $updated_data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'date_naiss' => 'sometimes|required|date',
            'niveau' => 'sometimes|required|string|max:255',
            'descriptif' => 'sometimes|required|string|max:255',
            'accord_donnees' => 'sometimes|required|boolean',
            'enneagramme' => 'nullable|string|max:255',
            'disc' => 'nullable|string|max:255',
            'mdp' => 'nullable|string|max:255',
        ]);
        $apprenant->update($updated_data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $apprenant = Apprenant::findOrFail($id);
        $apprenant->delete();

        return response()->json(['message' => 'Apprenant supprimé avec succès']);
    }
}
