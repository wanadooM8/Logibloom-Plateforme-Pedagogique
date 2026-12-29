<?php

namespace App\Http\Requests;

use App\Models\Parcours;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParcoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        $parcour = $this->route('parcour');

        return $parcour === null
            || ($parcour instanceof Parcours && $this->user()->can('update', $parcour));
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $professeurId = (int) $this->user()->id_prof;
        $matiereIds = array_map('intval', (array) $this->input('matiere_ids', []));

        return [
            'nom' => ['required', 'string', 'max:50'],
            'niveau' => ['required', 'string', 'max:15'],
            'description' => ['nullable', 'string', 'max:150'],
            'matiere_ids' => ['present', 'array'],
            'matiere_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('matieres', 'id_matiere')->where('id_prof', $professeurId),
            ],
            'notions' => ['present', 'array'],
            'notions.*.id_notion' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('notions', 'id_notion')->whereIn('id_matiere', $matiereIds),
            ],
            'notions.*.coef_progression' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nom' => 'nom du parcours',
            'niveau' => 'niveau scolaire',
            'matiere_ids.*' => 'matière',
            'notions.*.coef_progression' => 'coefficient',
        ];
    }

    /**
     * @return array{
     *     nom: string,
     *     niveau: string,
     *     description: string|null,
     *     matiere_ids: list<int>,
     *     notions: list<array{id_notion: int, coef_progression: int}>
     * }
     */
    public function donneesParcours(): array
    {
        $donnees = $this->validated();

        return [
            'nom' => $donnees['nom'],
            'niveau' => $donnees['niveau'],
            'description' => $donnees['description'] ?? null,
            'matiere_ids' => array_map('intval', $donnees['matiere_ids']),
            'notions' => array_map(
                static fn (array $notion): array => [
                    'id_notion' => (int) $notion['id_notion'],
                    'coef_progression' => (int) $notion['coef_progression'],
                ],
                $donnees['notions'],
            ),
        ];
    }
}
