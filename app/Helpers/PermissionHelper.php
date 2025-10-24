<?php

namespace App\Helpers;

use App\Models\Utilisateur;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LoginController;

class PermissionHelper
{
    /**
     * =========================================================================
     * 🎯 SYSTÈME DE PERMISSIONS PAR ÉTOILES (1-5) - COMPATIBLE EXISTANT
     * =========================================================================
     */

    /**
     * Vérifie si l'utilisateur a un niveau de permission minimum (1-5 étoiles)
     */
   /**
 * Vérifie si l'utilisateur a un niveau de permission minimum (1-5 étoiles)
 */
public static function hasMinPermission($niveauMinimum)
{
    try {
        // Priorité au système de session existant
        if (Session::has('user_permission_level')) {
            $niveauSession = Session::get('user_permission_level', 0);
            $niveauEtoiles = self::convertirEnEtoiles($niveauSession);
            return $niveauEtoiles >= $niveauMinimum;
        }

        // Fallback sur le modèle Utilisateur
        if (Auth::check()) {
            $user = Auth::user();
            
            // Vérifier que la propriété existe
            if (!property_exists($user, 'niveau_permission_max')) {
                return false;
            }
            
            return $user->niveau_permission_max >= $niveauMinimum;
        }
    } catch (\Exception $e) {
        // Logger l'erreur
        Log::warning('Erreur hasMinPermission: ' . $e->getMessage());
    }

    return false;
}

    /**
     * Vérifie l'accès à une fonctionnalité spécifique basée sur les étoiles
     */
    public static function canAccess($fonctionnalite)
    {
        $niveauUtilisateur = self::getPermissionLevel();
        
        // Mapping des fonctionnalités par niveau d'étoiles
        $accesParNiveau = [
            1 => ['consultation_stock', 'historique_ventes'], // ⭐
            2 => ['ventes', 'clients', 'encaissements'],      // ⭐⭐
            3 => ['gestion_stock', 'rapports_ventes', 'gestion_contacts'], // ⭐⭐⭐
            4 => ['gestion_achats', 'gestion_fournisseurs', 'rapports_commerciaux', 'equipe'], // ⭐⭐⭐⭐
            5 => ['acces_complet', 'gestion_utilisateurs', 'gestion_parametres', 'rapports_complets', 'export_donnees'] // ⭐⭐⭐⭐⭐
        ];

        // Admin (5 étoiles) a tout accès
        if ($niveauUtilisateur === 5) {
            return true;
        }

        // Vérifier l'accès pour le niveau utilisateur
        for ($niveau = 1; $niveau <= $niveauUtilisateur; $niveau++) {
            if (in_array($fonctionnalite, $accesParNiveau[$niveau] ?? [])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Récupère le niveau de permission de l'utilisateur (1-5 étoiles)
     */
  /**
 * Récupère le niveau de permission de l'utilisateur (1-5 étoiles)
 */
public static function getPermissionLevel()
{
    try {
        // Priorité au système de session existant
        if (app('session')->has('user_permission_level')) {
            $niveauSession = app('session')->get('user_permission_level', 0);
            // Convertir l'ancien système 1-10 vers 1-5 étoiles
            return self::convertirEnEtoiles($niveauSession);
        }

        // Fallback sur le modèle Utilisateur
        if (app('auth')->check()) {
            $user = app('auth')->user();
            return property_exists($user, 'niveau_permission_max') ? $user->niveau_permission_max : 1;
        }
    } catch (\Exception $e) {
        // Logger l'erreur et retourner le niveau par défaut
        Log::warning('Erreur PermissionHelper: ' . $e->getMessage());
    }

    return 1; // Niveau par défaut en cas d'erreur
}

    /**
     * Convertit l'ancien système 1-10 vers le nouveau 1-5 étoiles
     */
    private static function convertirEnEtoiles($ancienNiveau)
    {
        $conversion = [
            10 => 5, // Super Admin → ⭐⭐⭐⭐⭐
            9 => 5,  // Admin Principal → ⭐⭐⭐⭐⭐
            8 => 5,  // Administrateur → ⭐⭐⭐⭐⭐
            7 => 4,  // Superviseur Principal → ⭐⭐⭐⭐
            6 => 4,  // Superviseur → ⭐⭐⭐⭐
            5 => 3,  // Gestionnaire Senior → ⭐⭐⭐
            4 => 3,  // Gestionnaire → ⭐⭐⭐
            3 => 2,  // Collaborateur Expérimenté → ⭐⭐
            2 => 2,  // Collaborateur → ⭐⭐
            1 => 1   // Utilisateur → ⭐
        ];

        return $conversion[$ancienNiveau] ?? 1;
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES SPÉCIFIQUES PAR NIVEAU D'ÉTOILES
     * =========================================================================
     */

    /**
     * Vérifie si l'utilisateur est administrateur système (5 étoiles)
     */
    public static function isSuperAdmin()
    {
        return self::hasMinPermission(5);
    }

    /**
     * Vérifie si l'utilisateur est administrateur (4-5 étoiles)
     */
    public static function isAdmin()
    {
        return self::hasMinPermission(4);
    }

    /**
     * Vérifie si l'utilisateur est gestionnaire (3-5 étoiles)
     */
    public static function isManager()
    {
        return self::hasMinPermission(3);
    }

    /**
     * Vérifie si l'utilisateur est superviseur (2-5 étoiles)
     */
    public static function isSupervisor()
    {
        return self::hasMinPermission(2);
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES MÉTIER ADAPTÉES AUX ÉTOILES
     * =========================================================================
     */

    /**
     * Vérifie si l'utilisateur peut gérer les stocks (3+ étoiles)
     */
    public static function canManageStock()
    {
        return self::hasMinPermission(3) || self::canAccess('gestion_stock');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les ventes (2+ étoiles)
     */
    public static function canManageSales()
    {
        return self::hasMinPermission(2) || self::canAccess('gestion_ventes');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les utilisateurs (5 étoiles)
     */
    public static function canManageUsers()
    {
        return self::hasMinPermission(5) || self::canAccess('gestion_utilisateurs');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les paramètres (5 étoiles)
     */
    public static function canManageSettings()
    {
        return self::hasMinPermission(5) || self::canAccess('gestion_parametres');
    }

    /**
     * Vérifie si l'utilisateur a un accès complet (5 étoiles)
     */
    public static function hasFullAccess()
    {
        return self::hasMinPermission(5) || self::canAccess('acces_complet');
    }

    /**
     * Vérifie si l'utilisateur peut voir les rapports (3+ étoiles)
     */
    public static function canViewReports()
    {
        return self::hasMinPermission(3) || 
               self::canAccess('rapports_complets') || 
               self::canAccess('rapports_commerciaux') || 
               self::canAccess('rapports_ventes');
    }

    /**
     * Vérifie si l'utilisateur peut exporter des données (4+ étoiles)
     */
    public static function canExportData()
    {
        return self::hasMinPermission(4) || self::canAccess('export_donnees');
    }

    /**
     * Vérifie si l'utilisateur peut valider des commandes (3+ étoiles)
     */
    public static function canApproveOrders()
    {
        return self::hasMinPermission(3) || self::canAccess('validation_commandes');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les achats (4+ étoiles)
     */
    public static function canManagePurchases()
    {
        return self::hasMinPermission(4) || self::canAccess('gestion_achats');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les fournisseurs (4+ étoiles)
     */
    public static function canManageSuppliers()
    {
        return self::hasMinPermission(4) || self::canAccess('gestion_fournisseurs');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les promotions (3+ étoiles)
     */
    public static function canManagePromotions()
    {
        return self::hasMinPermission(3) || self::canAccess('gestion_promotions');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les employés (4+ étoiles)
     */
    public static function canManageEmployees()
    {
        return self::hasMinPermission(4) || self::canAccess('gestion_employes');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les rôles (5 étoiles)
     */
    public static function canManageRoles()
    {
        return self::hasMinPermission(5) || self::canAccess('gestion_roles');
    }

    /**
     * Vérifie si l'utilisateur peut consulter l'historique des ventes (1+ étoile)
     */
    public static function canViewSalesHistory()
    {
        return self::hasMinPermission(1) || self::canAccess('historique_ventes');
    }

    /**
     * Vérifie si l'utilisateur peut faire des encaissements (2+ étoiles)
     */
    public static function canProcessPayments()
    {
        return self::hasMinPermission(2) || self::canAccess('encaissements');
    }

    /**
     * Vérifie si l'utilisateur peut gérer les contacts clients (3+ étoiles)
     */
    public static function canManageContacts()
    {
        return self::hasMinPermission(3) || self::canAccess('gestion_contacts');
    }

    /**
     * Vérifie si l'utilisateur peut faire l'inventaire (3+ étoiles)
     */
    public static function canDoInventory()
    {
        return self::hasMinPermission(3) || self::canAccess('inventaire');
    }

    /**
     * Vérifie si l'utilisateur peut recevoir des marchandises (3+ étoiles)
     */
    public static function canReceiveGoods()
    {
        return self::hasMinPermission(3) || self::canAccess('reception');
    }

    /**
     * Vérifie si l'utilisateur peut préparer des commandes (2+ étoiles)
     */
    public static function canPrepareOrders()
    {
        return self::hasMinPermission(2) || self::canAccess('preparation_commandes');
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES EXISTANTES ADAPTÉES
     * =========================================================================
     */

    /**
     * Retourne les rôles de l'utilisateur
     */
   /**
 * Retourne les rôles de l'utilisateur
 */
public static function getUserRoles()
{
    try {
        // Vérifier si l'utilisateur est authentifié
        if (app('auth')->check()) {
            $user = app('auth')->user();
            
            // Vérifier si l'utilisateur a la relation roles
            if ($user && method_exists($user, 'getRelation') && $user->relationLoaded('roles')) {
                return $user->roles;
            }
            
            // Charger les rôles si pas déjà chargés
            if ($user && method_exists($user, 'roles')) {
                return $user->roles()->get();
            }
        }
    } catch (\Exception $e) {
        // En cas d'erreur, logger et continuer avec la session
        Log::warning('Erreur lors de la récupération des rôles: ' . $e->getMessage());
    }
    
    // Fallback sur le système de session
    $rolesSession = session('user_roles', []);
    
    if (is_array($rolesSession)) {
        return collect($rolesSession);
    }
    
    if ($rolesSession instanceof \Illuminate\Support\Collection) {
        return $rolesSession;
    }
    
    return collect();
}

    /**
     * Retourne le nom des rôles de l'utilisateur
     */
    public static function getUserRoleNames()
    {
        $roles = self::getUserRoles();
        
        if ($roles instanceof \Illuminate\Database\Eloquent\Collection) {
            return $roles->pluck('nom_role')->toArray();
        }
        
        return $roles->pluck('nom_role')->toArray();
    }

    /**
     * =========================================================================
     * 🎯 BADGES ET AFFICHAGE PAR ÉTOILES
     * =========================================================================
     */

    /**
     * Affiche un badge avec le niveau de permission en étoiles
     */
    public static function permissionBadge()
    {
        $niveau = self::getPermissionLevel();
        
        $badges = [
            5 => ['text' => '⭐⭐⭐⭐⭐ Admin Complet', 'class' => 'danger', 'description' => 'Accès complet'],
            4 => ['text' => '⭐⭐⭐⭐ Superviseur', 'class' => 'warning', 'description' => 'Accès avancé'],
            3 => ['text' => '⭐⭐⭐ Gestionnaire', 'class' => 'info', 'description' => 'Accès étendu'],
            2 => ['text' => '⭐⭐ Employé', 'class' => 'success', 'description' => 'Accès standard'],
            1 => ['text' => '⭐ Stagiaire', 'class' => 'secondary', 'description' => 'Accès limité']
        ];

        $badge = $badges[$niveau] ?? ['text' => '⭐ Non défini', 'class' => 'secondary', 'description' => 'Niveau inconnu'];
        
        return '<span class="badge badge-' . $badge['class'] . '" title="' . $badge['description'] . '">' . $badge['text'] . '</span>';
    }

    /**
     * Affiche uniquement les étoiles du niveau
     */
    public static function starsOnly()
    {
        $niveau = self::getPermissionLevel();
        $etoilesPleines = str_repeat('⭐', $niveau);
        $etoilesVides = str_repeat('☆', 5 - $niveau);
        
        return $etoilesPleines . $etoilesVides;
    }

    /**
     * Récupère la description du niveau
     */
    public static function getLevelDescription($niveau = null)
    {
        $niveau = $niveau ?? self::getPermissionLevel();
        
        $descriptions = [
            5 => 'Administrateur Complet - Accès à toutes les fonctionnalités',
            4 => 'Superviseur - Gestion avancée et rapports',
            3 => 'Gestionnaire - Gestion de département et stocks',
            2 => 'Employé - Opérations quotidiennes et ventes',
            1 => 'Stagiaire - Consultation et apprentissage'
        ];

        return $descriptions[$niveau] ?? 'Niveau non défini';
    }

    /**
     * Vérifie si l'utilisateur peut voir une page spécifique
     */
    public static function canViewPage($page)
    {
        $niveau = self::getPermissionLevel();
        
        $pagesParNiveau = [
            1 => ['tableau-bord', 'profil'], // ⭐
            2 => ['tableau-bord', 'profil', 'ventes', 'clients'], // ⭐⭐
            3 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports'], // ⭐⭐⭐
            4 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports', 'equipe', 'achats'], // ⭐⭐⭐⭐
            5 => ['*'] // ⭐⭐⭐⭐⭐ - Toutes les pages
        ];

        // Admin voit tout
        if ($niveau === 5) {
            return true;
        }

        return in_array('*', $pagesParNiveau[$niveau] ?? []) || 
               in_array($page, $pagesParNiveau[$niveau] ?? []);
    }

    /**
     * Récupère toutes les permissions de l'utilisateur
     */
    public static function getUserPermissions()
    {
        $niveau = self::getPermissionLevel();
        
        return [
            'niveau' => $niveau,
            'etoiles' => self::starsOnly(),
            'description' => self::getLevelDescription($niveau),
            'pages_accessibles' => self::getAccessiblePages($niveau),
            'fonctionnalites' => self::getAccessibleFeatures($niveau)
        ];
    }

    /**
     * =========================================================================
     * 🎯 NOUVELLES MÉTHODES POUR LE MODÈLE UTILISATEUR
     * =========================================================================
     */

    /**
     * Vérifie si l'utilisateur peut voir une page (pour le modèle Utilisateur)
     */
    public static function canView(Utilisateur $utilisateur, $page): bool
    {
        $niveau = $utilisateur->niveau_permission_max;
        
        $pagesParNiveau = [
            1 => ['tableau-bord', 'profil'], // ⭐
            2 => ['tableau-bord', 'profil', 'ventes', 'clients'], // ⭐⭐
            3 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports'], // ⭐⭐⭐
            4 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports', 'equipe', 'achats'], // ⭐⭐⭐⭐
            5 => ['*'] // ⭐⭐⭐⭐⭐ - Toutes les pages
        ];

        // Admin voit tout
        if ($niveau === 5) {
            return true;
        }

        return in_array('*', $pagesParNiveau[$niveau] ?? []) || 
               in_array($page, $pagesParNiveau[$niveau] ?? []);
    }

    /**
     * Vérifie si l'utilisateur a une restriction (pour le modèle Utilisateur)
     */
    public static function hasRestriction(Utilisateur $utilisateur, $restriction): bool
    {
        $niveau = $utilisateur->niveau_permission_max;
        
        $restrictionsParNiveau = [
            1 => ['pas_creation', 'pas_modification', 'pas_suppression', 'pas_export'], // ⭐
            2 => ['pas_suppression', 'pas_gestion_stock', 'pas_rapports'], // ⭐⭐
            3 => ['pas_suppression_systeme', 'pas_gestion_utilisateurs'], // ⭐⭐⭐
            4 => ['pas_admin_systeme'], // ⭐⭐⭐⭐
            5 => [] // ⭐⭐⭐⭐⭐ - Aucune restriction
        ];

        return in_array($restriction, $restrictionsParNiveau[$niveau] ?? []);
    }

    /**
     * Vérifie si l'utilisateur peut accéder à une route (pour le modèle Utilisateur)
     */
    public static function canAccessRoute(Utilisateur $utilisateur, $nomRoute): bool
    {
        $niveau = $utilisateur->niveau_permission_max;
        
        // Admin a accès à tout
        if ($niveau === 5) {
            return true;
        }

        $routesParNiveau = [
            1 => ['user.dashboard', 'user.profile.edit'], // ⭐
            2 => ['user.dashboard', 'user.profile.*', 'ventes.*', 'clients.*'], // ⭐⭐
            3 => ['user.dashboard', 'user.profile.*', 'ventes.*', 'clients.*', 'stocks.*', 'rapports.*'], // ⭐⭐⭐
            4 => ['user.dashboard', 'user.profile.*', 'ventes.*', 'clients.*', 'stocks.*', 'rapports.*', 'equipe.*', 'achats.*'], // ⭐⭐⭐⭐
        ];

        // Vérifier les permissions d'accès
        foreach ($routesParNiveau[$niveau] ?? [] as $pattern) {
            if (self::correspondPattern($pattern, $nomRoute)) {
                return true;
            }
        }

        return false;
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES UTILITAIRES
     * =========================================================================
     */

    /**
     * Récupère les pages accessibles pour un niveau
     */
    private static function getAccessiblePages($niveau)
    {
        $pages = [
            1 => ['tableau-bord', 'profil'],
            2 => ['tableau-bord', 'profil', 'ventes', 'clients'],
            3 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports'],
            4 => ['tableau-bord', 'profil', 'ventes', 'clients', 'stocks', 'rapports', 'equipe', 'achats'],
            5 => ['*']
        ];

        return $pages[$niveau] ?? $pages[1];
    }

    /**
     * Récupère les fonctionnalités accessibles pour un niveau
     */
    private static function getAccessibleFeatures($niveau)
    {
        $features = [
            1 => ['consultation', 'historique_ventes'],
            2 => ['ventes', 'clients', 'encaissements'],
            3 => ['gestion_stock', 'rapports_ventes', 'gestion_contacts', 'inventaire'],
            4 => ['gestion_achats', 'gestion_fournisseurs', 'rapports_commerciaux', 'equipe', 'export_donnees'],
            5 => ['acces_complet', 'gestion_utilisateurs', 'gestion_parametres', 'rapports_complets']
        ];

        return $features[$niveau] ?? $features[1];
    }

    /**
     * Helper pour le matching de pattern (support des wildcards)
     */
    private static function correspondPattern($pattern, $sujet): bool
    {
        if ($pattern === '*') {
            return true;
        }

        // Remplacer * par .* pour la regex
        $regexPattern = str_replace('*', '.*', $pattern);
        $regexPattern = '/^' . $regexPattern . '$/';

        return preg_match($regexPattern, $sujet) === 1;
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES DE DÉBOGAGE ET TEST
     * =========================================================================
     */

    /**
     * Affiche toutes les informations de permission (pour débogage)
     */
    public static function debugInfo()
    {
        $niveau = self::getPermissionLevel();
        
        return [
            'niveau_actuel' => $niveau,
            'etoiles' => self::starsOnly(),
            'description' => self::getLevelDescription($niveau),
            'est_admin' => self::isAdmin(),
            'est_gestionnaire' => self::isManager(),
            'peut_gerer_stocks' => self::canManageStock(),
            'peut_gerer_ventes' => self::canManageSales(),
            'peut_gerer_utilisateurs' => self::canManageUsers(),
            'pages_accessibles' => self::getAccessiblePages($niveau),
            'restrictions' => self::getRestrictions($niveau)
        ];
    }

    /**
     * Récupère les restrictions pour un niveau
     */
    private static function getRestrictions($niveau)
    {
        $restrictions = [
            1 => ['pas_creation', 'pas_modification', 'pas_suppression', 'pas_export'],
            2 => ['pas_suppression', 'pas_gestion_stock', 'pas_rapports'],
            3 => ['pas_suppression_systeme', 'pas_gestion_utilisateurs'],
            4 => ['pas_admin_systeme'],
            5 => []
        ];

        return $restrictions[$niveau] ?? $restrictions[1];
    }
}