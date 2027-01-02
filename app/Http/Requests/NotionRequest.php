<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NotionRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'coef_progression' => ['required', 'numeric', 'min:1', 'max:100'],
            'commentaire' => ['nullable', 'string', 'max:255'],
            'matiere_id' => [
                'required',
                'integer',
                Rule::exists('matieres', 'id_matiere')->where('id_prof', $this->user()->id_prof),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la notion est obligatoire.',
            'coef_progression.required' => 'Le coefficient est obligatoire.',
            'coef_progression.numeric' => 'Le coefficient doit être un nombre.',
            'coef_progression.min' => 'Le coefficient doit être compris entre 1 et 100.',
            'coef_progression.max' => 'Le coefficient doit être compris entre 1 et 100.',
            'matiere_id.required' => 'La matière est obligatoire.',
            'matiere_id.exists' => 'La matière sélectionnée est invalide.',
            'max' => 'Ce champ ne doit pas dépasser :max caractères.',
        ];
    }

    /**
     * Données prêtes à enregistrer : la colonne description n'accepte pas null.
     *
     * @return array<string, mixed>
     */
    public function donnees(): array
    {
        $donnees = $this->validated();
        $donnees['description'] ??= '';

        return $donnees;
    }
}
