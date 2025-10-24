<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UtilisateurRoleFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $estRequise = $this->isMethod('POST') ? 'required|' : 'sometimes|';
        
        return [
            'utilisateur_id' => $estRequise . 'exists:utilisateurs,id',
            'role_id' => $estRequise . 'exists:roles,id'
        ];
    }

    public function messages(): array
    {
        return [
            'utilisateur_id.required' => 'La sélection d\'un utilisateur est obligatoire.',
            'utilisateur_id.exists' => 'L\'utilisateur sélectionné n\'existe pas.',
            'role_id.required' => 'La sélection d\'un rôle est obligatoire.',
            'role_id.exists' => 'Le rôle sélectionné n\'existe pas.'
        ];
    }
}