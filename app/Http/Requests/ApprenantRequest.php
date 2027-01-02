<?php

namespace App\Http\Requests;

use App\Models\Apprenant;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création et modification d'un apprenant, avec ses responsables légaux.
 */
class ApprenantRequest extends FormRequest
{
    private const CHAMPS_RESPONSABLE = ['id_parent', 'nom', 'prenom', 'email', 'telephone'];

    private ?Apprenant $apprenant = null;

    /**
     * L'apprenant modifié doit appartenir au professeur connecté (404 sinon).
     */
    public function authorize(): bool
    {
        $id = $this->route('apprenant');

        if ($id !== null) {
            $this->apprenant = $this->user()->apprenants()->findOrFail($id);
        }

        return true;
    }

    /**
     * Apprenant à modifier.
     */
    public function apprenant(): Apprenant
    {
        return $this->apprenant ?? abort(404);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $requis = $this->apprenant ? ['sometimes', 'required'] : ['required'];

        return [
            'nom' => [...$requis, 'string', 'max:50'],
            'prenom' => [...$requis, 'string', 'max:50'],
            'date_naiss' => [...$requis, 'date', 'before:today'],
            'niveau' => [...$requis, 'string', 'max:10'],
            'accord_donnees' => [...$requis, 'boolean'],
            'descriptif' => ['nullable', 'string', 'max:150'],
            ...$this->reglesProfil(),
            'responsables' => ['sometimes', 'array', 'max:10'],
            'responsables.*' => ['array'],
            'responsables.*.id_parent' => [
                'nullable',
                'integer',
                'distinct',
                Rule::exists('responsables_legaux', 'id_parent')->where('id_appr', $this->apprenant->id_appr ?? 0),
            ],
            'responsables.*.nom' => ['required', 'string', 'max:50'],
            'responsables.*.prenom' => ['required', 'string', 'max:50'],
            'responsables.*.email' => ['required', 'string', 'email', 'max:50'],
            'responsables.*.telephone' => ['required', 'string', 'max:15', 'regex:/^\+?\d(?:[ .-]?\d){8,14}$/'],
        ];
    }

    /**
     * Le formulaire d'inscription envoie une méthode et un type ; la modification, les deux colonnes.
     *
     * @return array<string, list<string>>
     */
    private function reglesProfil(): array
    {
        return $this->apprenant
            ? [
                'disc' => ['nullable', 'string', 'max:15'],
                'enneagramme' => ['nullable', 'string', 'max:15'],
            ]
            : [
                'methode_profil' => ['nullable', 'in:DISC,Ennéagramme'],
                'type_profil' => ['nullable', 'required_with:methode_profil', 'string', 'max:15'],
            ];
    }

    /**
     * Un numéro international avec séparateurs dépasse les 15 caractères de la colonne : on les retire.
     */
    protected function prepareForValidation(): void
    {
        $responsables = $this->input('responsables');

        if (! is_array($responsables)) {
            return;
        }

        foreach ($responsables as $position => $responsable) {
            $telephone = is_array($responsable) ? ($responsable['telephone'] ?? null) : null;

            if (is_string($telephone) && mb_strlen($telephone) > 15) {
                $responsables[$position]['telephone'] = str_replace([' ', '.', '-'], '', $telephone);
            }
        }

        $this->merge(['responsables' => $responsables]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date_naiss' => 'date de naissance',
            'accord_donnees' => 'accord du responsable légal',
            'type_profil' => 'type de profil',
            'responsables' => 'responsables légaux',
            'responsables.*.id_parent' => 'responsable légal',
            'responsables.*.nom' => 'nom du responsable',
            'responsables.*.prenom' => 'prénom du responsable',
            'responsables.*.email' => 'adresse e-mail du responsable',
            'responsables.*.telephone' => 'téléphone du responsable',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'responsables.*.telephone.regex' => 'Saisissez un numéro de téléphone valide, par exemple 06 12 34 56 78.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function attributsApprenant(): array
    {
        $donnees = $this->safe()->except(['responsables', 'methode_profil', 'type_profil']);

        if ($this->apprenant === null) {
            $methode = $this->validated('methode_profil');
            $donnees['disc'] = $methode === 'DISC' ? $this->validated('type_profil') : null;
            $donnees['enneagramme'] = $methode === 'Ennéagramme' ? $this->validated('type_profil') : null;
        }

        return $donnees;
    }

    /**
     * Responsables envoyés, ou null si le formulaire ne les contient pas (ils restent alors inchangés).
     *
     * @return list<array{id_parent?: int|null, nom: string, prenom: string, email: string, telephone: string}>|null
     */
    public function responsables(): ?array
    {
        $responsables = $this->validated('responsables');

        return $responsables === null ? null : array_map(
            static fn (array $responsable): array => array_intersect_key($responsable, array_flip(self::CHAMPS_RESPONSABLE)),
            array_values($responsables),
        );
    }
}
