<?php

namespace App\Concerns;

use App\Models\Professeur;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate professeur profiles.
     *
     * @return array<string, array<int, Unique|ValidationRule|array<mixed>|string>>
     */
    protected function profileRules(?int $professeurId = null): array
    {
        return [
            'nom' => $this->nameRules(),
            'prenom' => $this->nameRules(),
            'email' => $this->emailRules($professeurId),
            'telephone' => $this->telephoneRules(),
        ];
    }

    /**
     * Get the validation rules used to validate a last name or first name.
     *
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:50'];
    }

    /**
     * Get the validation rules used to validate professeur emails.
     *
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
     */
    protected function emailRules(?int $professeurId = null): array
    {
        return [
            'required',
            'string',
            'email',
            'max:50',
            $professeurId === null
                ? Rule::unique(Professeur::class)
                : Rule::unique(Professeur::class)->ignore($professeurId, 'id_prof'),
        ];
    }

    /**
     * Get the validation rules used to validate professeur phone numbers.
     *
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
     */
    protected function telephoneRules(): array
    {
        return ['required', 'string', 'max:15'];
    }
}
