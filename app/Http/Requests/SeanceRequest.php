<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création et modification d'une séance : apprenants, matière et notions
 * doivent appartenir au professeur connecté.
 */
class SeanceRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $idProfesseur = (int) $this->user()->id_prof;

        return [
            'titre' => ['required', 'string', 'max:50'],
            'date_debut' => ['required', 'date'],
            'duree' => ['required', 'integer', 'min:1', 'max:600'],
            'apprenant_ids' => ['required', 'array', 'min:1'],
            'apprenant_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('apprenants', 'id_appr')->where('id_prof', $idProfesseur),
            ],
            'matiere_id' => [
                'required',
                'integer',
                Rule::exists('matieres', 'id_matiere')->where('id_prof', $idProfesseur),
            ],
            'notion_ids' => ['required', 'array', 'min:1'],
            'notion_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('notions', 'id_notion')->where('id_matiere', (int) $this->input('matiere_id')),
            ],
            'coefficient_notions' => ['nullable', 'array'],
            'coefficient_notions.*' => ['integer', 'min:1', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'titre' => 'titre',
            'date_debut' => 'date et heure',
            'duree' => 'durée',
            'apprenant_ids' => 'apprenants',
            'apprenant_ids.*' => 'apprenant',
            'matiere_id' => 'matière',
            'notion_ids' => 'notions',
            'notion_ids.*' => 'notion',
            'coefficient_notions.*' => 'coefficient',
        ];
    }

    /**
     * @return array{titre: string, date_debut: string, duree: int}
     */
    public function attributsSeance(): array
    {
        return [
            'titre' => $this->validated('titre'),
            'date_debut' => $this->validated('date_debut'),
            'duree' => (int) $this->validated('duree'),
        ];
    }

    /**
     * @return list<int>
     */
    public function apprenantIds(): array
    {
        return array_map('intval', $this->validated('apprenant_ids'));
    }

    /**
     * Coefficient de chaque notion choisie (1 si non précisé).
     *
     * @return array<int, int>
     */
    public function coefficientParNotion(): array
    {
        $coefficients = $this->validated('coefficient_notions') ?? [];

        $resultat = [];
        foreach ($this->validated('notion_ids') as $idNotion) {
            $resultat[(int) $idNotion] = (int) ($coefficients[$idNotion] ?? 1);
        }

        return $resultat;
    }
}
