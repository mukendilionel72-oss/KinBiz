<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeviseFormRequest extends FormRequest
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
        $isRequired = request()->isMethod("POST") ?"required|": "";
        return [
            //
            'id' => $isRequired.'string',
			'code_devise' => $isRequired.'string',
			'nom_devise' => $isRequired.'string',
			'symbole' => $isRequired.'string',
			'taux_change' => $isRequired.'string',
			'est_devise_base' => $isRequired.'string',
			'est_active' => $isRequired.'string',
			'created_at' => $isRequired.'string',
			'updated_at' => $isRequired.'string'
			
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            
        ]);
    }
}