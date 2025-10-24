<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isRequired = request()->isMethod("POST") ? "required|" : "";
        
        return [
            'nom_role' => $isRequired . 'string|max:50|unique:roles,nom_role,' . $this->id,
            'description' => 'nullable|string',
            'niveau_permission' => $isRequired . 'integer|min:1|max:5',
            'regles_acces' => 'nullable|json',
            'mots_cles' => 'nullable|json'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nom_role.required' => 'Le nom du rôle est obligatoire.',
            'nom_role.unique' => 'Ce nom de rôle existe déjà.',
            'nom_role.max' => 'Le nom du rôle ne peut pas dépasser 50 caractères.',
            'niveau_permission.required' => 'Le niveau de permission est obligatoire.',
            'niveau_permission.integer' => 'Le niveau de permission doit être un nombre entier.',
            'niveau_permission.min' => 'Le niveau de permission doit être au moins 1.',
            'niveau_permission.max' => 'Le niveau de permission ne peut pas dépasser 5.',
            'regles_acces.json' => 'Les règles d\'accès doivent être au format JSON valide.',
            'mots_cles.json' => 'Les mots-clés doivent être au format JSON valide.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        // Convertir les tableaux en JSON si nécessaire
        if ($this->has('regles_acces') && is_array($this->regles_acces)) {
            $this->merge([
                'regles_acces' => json_encode($this->regles_acces)
            ]);
        }

        if ($this->has('mots_cles') && is_array($this->mots_cles)) {
            $this->merge([
                'mots_cles' => json_encode($this->mots_cles)
            ]);
        }

        // Assurer que niveau_permission est un integer
        if ($this->has('niveau_permission')) {
            $this->merge([
                'niveau_permission' => (int) $this->niveau_permission
            ]);
        }
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Décoder les JSON après validation si nécessaire
        if (isset($validated['regles_acces']) && is_string($validated['regles_acces'])) {
            $validated['regles_acces'] = json_decode($validated['regles_acces'], true) ?? [];
        }

        if (isset($validated['mots_cles']) && is_string($validated['mots_cles'])) {
            $validated['mots_cles'] = json_decode($validated['mots_cles'], true) ?? [];
        }

        return $validated;
    }
}