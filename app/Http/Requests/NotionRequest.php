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
            'nom' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:150'],
            'coef_progression' => ['required', 'integer', 'between:1,10'],
            'commentaire' => ['nullable', 'string', 'max:150'],
            'id_matiere' => [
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
            'coef_progression.integer' => 'Le coefficient doit être un nombre entier.',
            'coef_progression.between' => 'Le coefficient doit être compris entre 1 et 10.',
            'id_matiere.required' => 'La matière est obligatoire.',
            'id_matiere.exists' => 'La matière sélectionnée est invalide.',
            'max' => 'Ce champ ne doit pas dépasser :max caractères.',
        ];
    }
}
