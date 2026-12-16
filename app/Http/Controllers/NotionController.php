<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $notions = Notion::with('matiere')->orderBy('nom')->get();

        return Inertia::render('notions/index', [
            'notions' => $notions,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('notions/create', [
            'matieres' => Matiere::query()->orderBy('nom')->get(['id_matiere', 'nom']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'coef_progression' => 'required|numeric|min:1|max:100',
            'commentaire' => 'nullable|string|max:255',
            'matiere_id' => 'required|integer|exists:matieres,id_matiere',
        ]);

        $data['description'] ??= '';

        Notion::create($data);

        return redirect()->route('notions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): Response
    {
        return Inertia::render('notions/show', [
            'notions' => Notion::with('matiere')->findOrFail($id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): Response
    {
        return Inertia::render('notions/edit', [
            'notions' => Notion::with('matiere')->findOrFail($id),
            'matieres' => Matiere::query()->orderBy('nom')->get(['id_matiere', 'nom']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $notion = Notion::findOrFail($id);
        $updatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'coef_progression' => 'required|numeric|min:1|max:100',
            'commentaire' => 'nullable|string|max:255',
            'matiere_id' => 'required|integer|exists:matieres,id_matiere',
        ]);

        $updatedData['description'] ??= '';
        $notion->update($updatedData);

        return redirect()->route('notions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $notion = Notion::findOrFail($id);
        $notion->delete();

        return redirect()->route('notions.index');
    }
}
