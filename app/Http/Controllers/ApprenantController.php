<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApprenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $request->user()->apprenants()->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $new_apprenant = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naiss' => 'required|date',
            'niveau' => 'required|string|max:255',
            'descriptif' => 'required|string|max:255',
            'accord_donnees' => 'required|boolean',
            'enneagramme' => 'nullable|string|max:255',
            'disc' => 'nullable|string|max:255',
            'mdp' => 'nullable|string|max:255',
        ]);

        return $request->user()->apprenants()->create($new_apprenant);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        return $request->user()->apprenants()->findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $apprenant = $request->user()->apprenants()->findOrFail($id);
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

        return $apprenant;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $apprenant = $request->user()->apprenants()->findOrFail($id);
        $apprenant->delete();

        return response()->json(['message' => 'Apprenant supprimé avec succès']);
    }
}
