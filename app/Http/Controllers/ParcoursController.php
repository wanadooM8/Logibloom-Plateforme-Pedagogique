<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParcoursRequest;
use App\Models\Matiere;
use App\Models\Notion;
use App\Models\Parcours;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ParcoursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $parcours = Parcours::pourProfesseur($request->user()->id_prof)
            ->with('matieres')
            ->get();

        return Inertia::render('parcours/Index', [
            'parcours' => $parcours,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): Response
    {
        $niveaux = $request->user()->apprenants()
            ->select('niveau')
            ->distinct()
            ->orderBy('niveau')
            ->pluck('niveau')
            ->all();

        return Inertia::render('parcours/Create', [
            'matieresDisponibles' => $this->matieresDisponibles((int) $request->user()->id_prof),
            'niveaux' => array_values(array_unique([
                'Sixième',
                'Cinquième',
                'Quatrième',
                'Troisième',
                'CM2',
                ...$niveaux,
            ])),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParcoursRequest $request): RedirectResponse
    {
        $donnees = $request->donneesParcours();

        $parcour = DB::transaction(function () use ($donnees, $request): Parcours {
            $parcour = Parcours::query()->create([
                'nom' => $donnees['nom'],
                'niveau' => $donnees['niveau'],
                'description' => $donnees['description'],
                'id_prof' => (int) $request->user()->id_prof,
            ]);

            $parcour->matieres()->sync($donnees['matiere_ids']);
            $this->mettreAJourCoefficients($donnees['notions']);

            return $parcour;
        });

        return to_route('parcours.show', $parcour)->with('success', 'Parcours créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Parcours $parcour): Response
    {
        Gate::authorize('view', $parcour);

        $parcour->load('matieres.notions');

        $professeurId = (int) $parcour->id_prof;
        $matiereIds = $parcour->matieres->pluck('id_matiere');
        $inscriptions = $matiereIds->isEmpty()
            ? collect()
            : DB::table('inscrire')
                ->join('matieres', 'matieres.id_matiere', '=', 'inscrire.id_matiere')
                ->join('apprenants', 'apprenants.id_appr', '=', 'inscrire.id_appr')
                ->whereIn('inscrire.id_matiere', $matiereIds)
                ->where('matieres.id_prof', $professeurId)
                ->where('apprenants.id_prof', $professeurId)
                ->distinct()
                ->get(['inscrire.id_appr', 'inscrire.etat']);

        $effectifs = [
            'total' => $inscriptions->pluck('id_appr')->unique()->count(),
            'en_cours' => $inscriptions->where('etat', 2)->count(),
            'a_venir' => $inscriptions->where('etat', 1)->count(),
            'termines' => $inscriptions->where('etat', 3)->count(),
        ];

        return Inertia::render('parcours/Show', [
            'parcours' => [
                'id_parcours' => $parcour->id_parcours,
                'nom' => $parcour->nom,
                'niveau' => $parcour->niveau,
                'description' => $parcour->description,
                'matieres' => $parcour->matieres
                    ->map(fn (Matiere $matiere): array => $this->donneesMatiere($matiere))
                    ->values(),
            ],
            'matiereIds' => $matiereIds->all(),
            'matieresDisponibles' => $this->matieresDisponibles($professeurId),
            'effectifs' => $effectifs,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parcours $parcour)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ParcoursRequest $request, Parcours $parcour): RedirectResponse
    {
        $donnees = $request->donneesParcours();

        DB::transaction(function () use ($donnees, $parcour): void {
            $parcour->update([
                'nom' => $donnees['nom'],
                'niveau' => $donnees['niveau'],
                'description' => $donnees['description'] ?? null,
            ]);

            $parcour->matieres()->sync($donnees['matiere_ids']);
            $this->mettreAJourCoefficients($donnees['notions']);
        });

        return to_route('parcours.show', $parcour)->with('success', 'Parcours mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parcours $parcour): RedirectResponse
    {
        Gate::authorize('delete', $parcour);
        $parcour->delete();

        return to_route('parcours.index')->with('success', 'Parcours supprimé.');
    }

    /**
     * @return Collection<int, array{
     *     id_matiere: int,
     *     nom: string,
     *     description: string|null,
     *     notions: Collection<int, array{
     *         id_notion: int,
     *         nom: string,
     *         description: string|null,
     *         coef_progression: int
     *     }>
     * }>
     */
    private function matieresDisponibles(int $professeurId): Collection
    {
        return Matiere::pourProfesseur($professeurId)
            ->with(['notions' => fn ($query) => $query->orderBy('nom')])
            ->orderBy('nom')
            ->get(['id_matiere', 'nom', 'description'])
            ->map(fn (Matiere $matiere): array => $this->donneesMatiere($matiere))
            ->values();
    }

    /**
     * @return array{
     *     id_matiere: int,
     *     nom: string,
     *     description: string|null,
     *     notions: Collection<int, array{
     *         id_notion: int,
     *         nom: string,
     *         description: string|null,
     *         coef_progression: int
     *     }>
     * }
     */
    private function donneesMatiere(Matiere $matiere): array
    {
        return [
            'id_matiere' => $matiere->id_matiere,
            'nom' => $matiere->nom,
            'description' => $matiere->description,
            'notions' => $matiere->notions->map(fn (Notion $notion): array => [
                'id_notion' => $notion->id_notion,
                'nom' => $notion->nom,
                'description' => $notion->description,
                'coef_progression' => $notion->coef_progression,
            ])->values(),
        ];
    }

    /**
     * @param  list<array{id_notion: int, coef_progression: int}>  $notions
     */
    private function mettreAJourCoefficients(array $notions): void
    {
        foreach ($notions as $notion) {
            Notion::query()
                ->whereKey($notion['id_notion'])
                ->update(['coef_progression' => $notion['coef_progression']]);
        }
    }
}
