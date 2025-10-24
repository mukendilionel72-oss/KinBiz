<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RoleService
{
    /**
     * Récupère les informations détaillées des rôles d'un utilisateur
     */
    public function getUserRolesWithDetails($userId)
    {
        return DB::table('utilisateur_role as ur')
            ->join('roles as r', 'ur.role_id', '=', 'r.id')
            ->where('ur.utilisateur_id', $userId)
            ->select(
                'r.id',
                'r.nom_role',
                'r.description',
                'r.niveau_permission',
                'r.regles_acces',
                'r.mots_cles'
            )
            ->orderBy('r.niveau_permission', 'desc')
            ->get()
            ->map(function ($role) {
                // Décoder les règles d'accès JSON
                $role->regles_acces = json_decode($role->regles_acces, true) ?? [];
                $role->mots_cles = json_decode($role->mots_cles, true) ?? [];
                return $role;
            });
    }

    /**
     * Récupère le niveau de permission maximum de l'utilisateur
     */
    public function getMaxPermissionLevel($userId)
    {
        return DB::table('utilisateur_role as ur')
            ->join('roles as r', 'ur.role_id', '=', 'r.id')
            ->where('ur.utilisateur_id', $userId)
            ->max('r.niveau_permission');
    }

    /**
     * Vérifie si l'utilisateur a accès à une fonctionnalité
     */
    public function canAccess($userId, $feature)
    {
        $roles = $this->getUserRolesWithDetails($userId);

        foreach ($roles as $role) {
            if (isset($role->regles_acces[$feature]) && $role->regles_acces[$feature] === true) {
                return true;
            }
        }

        return false;
    }

    /**
     * Génère un message de bienvenue personnalisé basé sur les rôles
     */
    public function generateWelcomeMessage($roles)
    {
        if ($roles->isEmpty()) {
            return "Bienvenue ! Votre compte a été activé.";
        }

        $mainRole = $roles->first();
        $permissionLevel = $mainRole->niveau_permission;

        // Messages basés sur le niveau de permission
        $permissionMessages = [
            'high' => [
                'range' => [8, 10],
                'messages' => [
                    "Bienvenue Responsable ! Accès complet au système activé.",
                    "Bienvenue Administrateur ! Supervision système activée.",
                    "Bienvenue Directeur ! Gestion globale autorisée."
                ]
            ],
            'medium' => [
                'range' => [4, 7],
                'messages' => [
                    "Bienvenue Gestionnaire ! Outils de gestion activés.",
                    "Bienvenue Superviseur ! Supervision d'équipe autorisée.",
                    "Bienvenue Coordinateur ! Gestion opérationnelle activée."
                ]
            ],
            'low' => [
                'range' => [1, 3],
                'messages' => [
                    "Bienvenue Collaborateur ! Espace de travail activé.",
                    "Bienvenue Équipier ! Outils métier disponibles.",
                    "Bienvenue Utilisateur ! Accès aux fonctionnalités de base."
                ]
            ]
        ];

        // Sélectionne la catégorie de permission
        $category = 'low';
        foreach ($permissionMessages as $cat => $data) {
            if ($permissionLevel >= $data['range'][0] && $permissionLevel <= $data['range'][1]) {
                $category = $cat;
                break;
            }
        }

        // Message basé sur les mots-clés du rôle
        $keywordMessage = $this->getMessageFromKeywords($mainRole->mots_cles);
        
        if ($keywordMessage) {
            return $keywordMessage;
        }

        // Message aléatoire dans la catégorie
        $messages = $permissionMessages[$category]['messages'];
        return $messages[array_rand($messages)];
    }

    /**
     * Génère un message basé sur les mots-clés du rôle
     */
    private function getMessageFromKeywords($keywords)
    {
        $keywordMessages = [
            'systeme' => "Bienvenue Administrateur Système ! Contrôle complet activé.",
            'administration' => "Bienvenue Administrateur ! Gestion centrale autorisée.",
            'gestion' => "Bienvenue Gestionnaire ! Outils de supervision activés.",
            'supervision' => "Bienvenue Superviseur ! Monitoring opérationnel activé.",
            'commercial' => "Bienvenue Commercial ! Portefeuille clients activé.",
            'ventes' => "Bienvenue Vendeur ! Interface commerciale disponible.",
            'caisse' => "Bienvenue Caissier ! Terminal de paiement activé.",
            'stock' => "Bienvenue Stockiste ! Gestion d'inventaire autorisée.",
            'equipe' => "Bienvenue Chef d'Équipe ! Gestion collaborative activée.",
            'parametres' => "Bienvenue Technicien Système ! Configuration activée.",
            'securite' => "Bienvenue Responsable Sécurité ! Contrôles activés.",
            'rapports' => "Bienvenue Analyste ! Outils de reporting disponibles.",
            'marketing' => "Bienvenue Marketing ! Campagnes et promotions activées."
        ];

        foreach ($keywords as $keyword) {
            if (isset($keywordMessages[$keyword])) {
                return $keywordMessages[$keyword];
            }
        }

        return null;
    }

    /**
     * Récupère toutes les permissions disponibles pour l'utilisateur
     */
    public function getAllUserPermissions($userId)
    {
        $roles = $this->getUserRolesWithDetails($userId);
        $permissions = [];

        foreach ($roles as $role) {
            foreach ($role->regles_acces as $permission => $granted) {
                if ($granted === true) {
                    $permissions[$permission] = true;
                }
            }
        }

        return array_keys($permissions);
    }

    /**
     * Vérifie si l'utilisateur a au moins un rôle parmi ceux spécifiés
     */
    public function hasAnyRole($userId, $roleNames)
    {
        $roles = $this->getUserRolesWithDetails($userId);
        return $roles->whereIn('nom_role', $roleNames)->isNotEmpty();
    }
}