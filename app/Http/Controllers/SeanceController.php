<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SeanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->string('search'));

        $seances = Seance::query()
            ->when($search !== '', fn ($query) => $query->where('titre', 'like', "%{$search}%"))
            ->orderByDesc('date_debut')
            ->get();

        return Inertia::render('seances/Index', [
            'seances' => $seances,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('seances/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'duree' => ['required', 'date_format:H:i'],
        ]);

        Seance::create($validated);

        return to_route('seances.index')->with('success', 'Séance créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Seance $seance): Response
    {
        return Inertia::render('seances/Show', [
            'seance' => $seance,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Seance $seance): Response
    {
        return Inertia::render('seances/Edit', [
            'seance' => $seance,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seance $seance)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'duree' => ['required', 'date_format:H:i'],
        ]);

        $seance->update($validated);

        return to_route('seances.index')->with('success', 'Séance mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seance $seance)
    {
        $seance->delete();

        return to_route('seances.index')->with('success', 'Séance supprimée avec succès.');
    }
}
