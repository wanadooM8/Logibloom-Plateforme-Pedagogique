<?php

namespace App\Http\Requests;

use App\Enums\Indicateur;
use App\Enums\Pilier;
use App\Models\Metrique;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Création et modification d'une métrique.
 * Un indicateur sert à un calcul de métacognition : il n'est porté que par une métrique
 * du professeur, et cette métrique appartient au pilier Métacognition.
 */
class MetriqueRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $metrique = $this->route('metrique');

        return [
            'nom' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:150'],
            'pilier_cognitif' => ['required', Rule::enum(Pilier::class)],
            'indicateur' => [
                'nullable',
                Rule::enum(Indicateur::class),
                Rule::unique('metriques', 'indicateur')
                    ->where('id_prof', (int) $this->user()->id_prof)
                    ->ignore($metrique instanceof Metrique ? $metrique->id_metrique : null, 'id_metrique'),
            ],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->filled('indicateur') && $this->input('pilier_cognitif') !== Pilier::Metacognition->value) {
                    $validator->errors()->add('pilier_cognitif', 'Une métrique utilisée pour un calcul appartient au pilier Métacognition.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'description' => 'description',
            'pilier_cognitif' => 'pilier cognitif',
            'indicateur' => 'indicateur',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'indicateur.unique' => 'Une autre de vos métriques sert déjà à ce calcul.',
        ];
    }

    /**
     * @return array{nom: string, description: string|null, pilier_cognitif: string, indicateur: string|null}
     */
    public function attributsMetrique(): array
    {
        return [
            'nom' => $this->validated('nom'),
            'description' => $this->validated('description'),
            'pilier_cognitif' => $this->validated('pilier_cognitif'),
            'indicateur' => $this->validated('indicateur'),
        ];
    }
}
