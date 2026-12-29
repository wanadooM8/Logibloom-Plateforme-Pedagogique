<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matieres = Matiere::all();

        return response()->json($matieres);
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
        $new_matiere = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'id_prof' => 'required|exists:professeurs,id_prof',
            'ended_at' => 'nullable|date',
        ]);

        return Matiere::create($new_matiere);
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere)
    {
        return response()->json($matiere);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matiere $matiere)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matiere $matiere)
    {
        $matiere = Matiere::findOrFail($matiere->id_matiere);
        $updated_data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'id_prof' => 'required|exists:professeurs,id_prof',
            'ended_at' => 'nullable|date',
        ]);

        $matiere->update($updated_data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matiere $matiere)
    {
        $matiere = Matiere::findOrFail($matiere->id_matiere);
        $matiere->delete();

        return response()->json(['message' => 'Matière supprimée avec succès.']);
    }
}
