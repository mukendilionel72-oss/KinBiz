<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UtilisateurFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('id');
        $isRequired = $this->isMethod("POST") ? "required|" : "sometimes|";

        return [
            'nom' => $isRequired . 'string|max:255',
            'adresse' => $isRequired . 'string|max:255',
            'email' => $isRequired . 'email|max:255|unique:utilisateurs,email,' . $userId,
            'mot_de_passe' => $this->isMethod("POST") ? 'required|string|min:8' : 'sometimes|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'indicatif' => 'nullable|string|max:5',
            'imageUrl' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            
            // CHAMPS PROFESSIONNELS
            'poste' => $isRequired . 'string|max:255',
            'departement' => $isRequired . 'string|max:255',
            'date_embauche' => $isRequired . 'date',
            'type_contrat' => $isRequired . 'in:CDI,CDD,INTERIM,STAGE',
            'statut' => 'sometimes|in:ACTIF,INACTIF,CONGE',
            
            // RÔLES
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id'
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'adresse.required' => 'L\'adresse est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'mot_de_passe.required' => 'Le mot de passe est obligatoire.',
            'mot_de_passe.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'imageUrl.image' => 'Le fichier doit être une image.',
            'imageUrl.mimes' => 'L\'image doit être de type: jpeg, png, jpg, gif, webp.',
            'imageUrl.max' => 'L\'image ne doit pas dépasser 2Mo.',
            
            // MESSAGES PROFESSIONNELS
            'poste.required' => 'Le poste est obligatoire.',
            'departement.required' => 'Le département est obligatoire.',
            'date_embauche.required' => 'La date d\'embauche est obligatoire.',
            'date_embauche.date' => 'La date d\'embauche doit être une date valide.',
            'type_contrat.required' => 'Le type de contrat est obligatoire.',
            'type_contrat.in' => 'Le type de contrat doit être CDI, CDD, INTERIM ou STAGE.',
            'statut.in' => 'Le statut doit être ACTIF, INACTIF ou CONGE.',
            
            // MESSAGES RÔLES
            'roles.array' => 'Les rôles doivent être sélectionnés sous forme de liste.',
            'roles.*.exists' => 'Un des rôles sélectionnés n\'existe pas.'
        ];
    }

    public function prepareForValidation()
    {
        // Si c'est une mise à jour et que le mot de passe est vide, on le retire
        if ($this->isMethod("PUT") && empty($this->mot_de_passe)) {
            $this->request->remove('mot_de_passe');
        }

        // Définir une valeur par défaut pour le statut si non fourni
        if (!$this->has('statut')) {
            $this->merge([
                'statut' => 'ACTIF'
            ]);
        }

        // Définir une valeur par défaut pour le type de contrat si non fourni
        if (!$this->has('type_contrat') && $this->isMethod("POST")) {
            $this->merge([
                'type_contrat' => 'CDI'
            ]);
        }

        // Nettoyer le numéro de téléphone (supprimer les espaces)
        if ($this->has('telephone')) {
            $this->merge([
                'telephone' => preg_replace('/\s+/', '', $this->telephone)
            ]);
        }
    }

    public function attributes(): array
    {
        return [
            'imageUrl' => 'photo de profil',
            'mot_de_passe' => 'mot de passe'
        ];
    }
}