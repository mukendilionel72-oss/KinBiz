<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Param_systemFormRequest extends FormRequest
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
            // Informations de la plateforme
            'nom_plateforme' => $isRequired . 'string|max:255',
            'slogan' => 'nullable|string|max:500',
            'description_plateforme' => 'nullable|string',
            'version' => $isRequired . 'string|max:50',
            
            // Informations de contact
            'email_contact' => 'nullable|email|max:255',
            'telephone_contact' => 'nullable|string|max:50',
            'adresse_physique' => 'nullable|string',
            'site_web' => 'nullable|url|max:255',
            
            // Configuration business
            'devise_par_defaut' => $isRequired . 'string|max:10',
            'fuseau_horaire' => $isRequired . 'string|max:50',
            'format_date' => $isRequired . 'string|max:50',
            'langue_par_defaut' => $isRequired . 'string|max:10',
            
            // Paramètres financiers
            'taux_tva' => 'nullable|numeric|min:0|max:100',
            'seuil_alerte_stock' => 'nullable|integer|min:1',
            'marge_beneficiaire_min' => 'nullable|numeric|min:0|max:100',
            
            // Paramètres notifications
            'notifier_stock_faible' => 'boolean',
            'notifier_stock_epuise' => 'boolean',
            'notifier_ventes_journalieres' => 'boolean',
            
            // Logo et apparence (images)
            'logo_plateforme' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon_plateforme' => 'nullable|image|mimes:ico,png,jpg,gif,svg|max:1024',
            
            // CORRECTION : Regex qui accepte avec ou sans #
            'couleur_principale' => 'nullable|string|max:7|regex:/^#?[0-9A-F]{6}$/i',
            'couleur_secondaire' => 'nullable|string|max:7|regex:/^#?[0-9A-F]{6}$/i',
            
            // Sécurité et accès
            'duree_session' => 'nullable|integer|min:5|max:480',
            'tentatives_connexion' => 'nullable|integer|min:1|max:10',
            'maintenance_mode' => 'boolean',
            'message_maintenance' => 'nullable|string',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nom_plateforme' => 'nom de la plateforme',
            'email_contact' => 'email de contact',
            'telephone_contact' => 'téléphone de contact',
            'devise_par_defaut' => 'devise par défaut',
            'fuseau_horaire' => 'fuseau horaire',
            'logo_plateforme' => 'logo de la plateforme',
            'favicon_plateforme' => 'favicon',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'logo_plateforme.image' => 'Le logo doit être une image valide',
            'logo_plateforme.max' => 'Le logo ne doit pas dépasser 2MB',
            'favicon_plateforme.max' => 'Le favicon ne doit pas dépasser 1MB',
            
            // CORRECTION : Messages d'erreur mis à jour
            'couleur_principale.regex' => 'La couleur principale doit être au format hexadécimal (6 caractères, avec ou sans #). Ex: #1ed760 ou 1ed760',
            'couleur_secondaire.regex' => 'La couleur secondaire doit être au format hexadécimal (6 caractères, avec ou sans #). Ex: #3498db ou 3498db',
        ];
    }

    public function prepareForValidation()
    {
        // CORRECTION : Normalisation des couleurs - ajouter # si absent
        $couleurs = ['couleur_principale', 'couleur_secondaire'];
        
        foreach ($couleurs as $couleur) {
            if ($this->has($couleur) && !empty($this->$couleur)) {
                $valeur = $this->$couleur;
                // Si la valeur ne commence pas par # et a 6 caractères hexadécimaux, ajouter #
                if (!str_starts_with($valeur, '#') && preg_match('/^[0-9A-F]{6}$/i', $valeur)) {
                    $this->merge([
                        $couleur => '#' . $valeur
                    ]);
                }
            }
        }

        $this->merge([
            // Conversion des valeurs booléennes
            'notifier_stock_faible' => $this->boolean('notifier_stock_faible'),
            'notifier_stock_epuise' => $this->boolean('notifier_stock_epuise'),
            'notifier_ventes_journalieres' => $this->boolean('notifier_ventes_journalieres'),
            'maintenance_mode' => $this->boolean('maintenance_mode'),
            
            // Valeurs par défaut si non fournies
            'taux_tva' => $this->taux_tva ?? 0.00,
            'seuil_alerte_stock' => $this->seuil_alerte_stock ?? 5,
            'marge_beneficiaire_min' => $this->marge_beneficiaire_min ?? 20.00,
            'duree_session' => $this->duree_session ?? 120,
            'tentatives_connexion' => $this->tentatives_connexion ?? 3,
        ]);
    }
}