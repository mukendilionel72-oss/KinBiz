<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategorieFormRequest extends FormRequest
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
            'utilisateur_id' => $isRequired . 'exists:utilisateurs,id',
            'nom_categorie' => $isRequired . 'string|max:255',
            'description' => 'nullable|string',
            // Supprimez created_at et updated_at - ils sont gérés automatiquement
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'utilisateur_id.required' => 'L\'utilisateur est obligatoire.',
            'utilisateur_id.exists' => 'L\'utilisateur sélectionné n\'existe pas.',
            'nom_categorie.required' => 'Le nom de la catégorie est obligatoire.',
            'nom_categorie.string' => 'Le nom de la catégorie doit être une chaîne de caractères.',
            'nom_categorie.max' => 'Le nom de la catégorie ne peut pas dépasser 255 caractères.',
            'description.string' => 'La description doit être une chaîne de caractères.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    public function prepareForValidation()
    {
        // Nettoyage des données
        $this->merge([
            'nom_categorie' => trim($this->nom_categorie),
            'description' => $this->description ? trim($this->description) : null,
        ]);
    }
}