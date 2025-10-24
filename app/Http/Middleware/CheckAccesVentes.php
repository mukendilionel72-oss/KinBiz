<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccesVentes
{
    /**
     * Gérer la requête entrante
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Vérifier si l'utilisateur est connecté
        if (!$user) {
            return redirect()->route('login')
                             ->with('erreur', 'Veuillez vous connecter pour accéder aux ventes');
        }

        // Vérifier le rôle depuis la table utilisateur_role
        if (!$this->utilisateurPeutAccederVentes($user)) {
            return redirect()->route('acces.refuse')
                             ->with('erreur', 'Accès non autorisé aux ventes. Rôle insuffisant.');
        }

        // Vérifications spécifiques par rôle
        if (!$this->verifierPermissionsParRole($user, $request)) {
            return redirect()->route('tableau.bord')
                             ->with('warning', 'Action non autorisée avec votre rôle');
        }

        // Vérifier si l'utilisateur est actif
        if (!$user->est_actif) {
            return redirect()->route('compte.desactive')
                             ->with('erreur', 'Votre compte est désactivé');
        }

        return $next($request);
    }

    /**
     * Vérifier si l'utilisateur peut accéder aux ventes basé sur ses rôles
     */
    protected function utilisateurPeutAccederVentes(User $user): bool
    {
        // Rôles autorisés à accéder aux ventes
        $rolesVentes = ['admin', 'gerant', 'vendeur', 'caissier'];
        
        // Vérifier les rôles de l'utilisateur depuis la table utilisateur_role
        $rolesUtilisateur = $user->roles()->pluck('nom_role')->toArray();
        
        return !empty(array_intersect($rolesVentes, $rolesUtilisateur));
    }

    /**
     * Vérifier les permissions spécifiques selon le rôle
     */
    protected function verifierPermissionsParRole(User $user, Request $request): bool
    {
        $route = $request->route()->getName();
        $method = $request->method();
        $rolesUtilisateur = $user->roles()->pluck('nom_role')->toArray();

        // Admin et gérant ont tous les droits
        if (array_intersect(['admin', 'gerant'], $rolesUtilisateur)) {
            return true;
        }

        // Vendeurs peuvent tout faire sauf supprimer des ventes
        if (in_array('vendeur', $rolesUtilisateur)) {
            return $method !== 'DELETE';
        }

        // Caissiers limités aux actions basiques
        if (in_array('caissier', $rolesUtilisateur)) {
            return $this->caissierPeutAcceder($route, $method);
        }

        return false;
    }

    /**
     * Permissions spécifiques pour les caissiers
     */
    protected function caissierPeutAcceder(string $route, string $method): bool
    {
        // Routes autorisées pour les caissiers
        $routesAutorisees = [
            'ventes.index',
            'ventes.create', 
            'ventes.store',
            'ventes.show',
            'ventes.rapide',
            'clients.search',
            'produits.search',
            'paiements.create',
            'paiements.store'
        ];

        // Méthodes autorisées (pas de DELETE, PUT pour modification sensible)
        $methodesAutorisees = ['GET', 'POST'];

        return in_array($route, $routesAutorisees) && in_array($method, $methodesAutorisees);
    }

    /**
     * Vérifier les limites de l'utilisateur (si applicable)
     */
    protected function verifierLimitesUtilisateur(User $user): bool
    {
        // Vérifier le nombre de ventes aujourd'hui pour les utilisateurs limités
        if ($this->utilisateurALimites($user)) {
            $ventesAujourdhui = Vente::where('utilisateur_id', $user->id)
                ->whereDate('created_at', today())
                ->count();

            $limiteVentes = $user->limite_ventes_quotidienne ?? 50;

            if ($ventesAujourdhui >= $limiteVentes) {
                return false;
            }
        }

        return true;
    }

    /**
     * Vérifier si l'utilisateur a des limites de ventes
     */
    protected function utilisateurALimites(User $user): bool
    {
        $rolesSansLimites = ['admin', 'gerant'];
        $rolesUtilisateur = $user->roles()->pluck('nom_role')->toArray();
        
        return empty(array_intersect($rolesSansLimites, $rolesUtilisateur));
    }

    /**
     * Vérifier l'accès à une vente spécifique
     */
    protected function verifierAccesVenteSpecifique(User $user, Request $request): bool
    {
        // Si la route contient un ID de vente, vérifier les permissions
        $venteId = $request->route('vente');
        
        if ($venteId) {
            try {
                $vente = Vente::findOrFail($venteId);
                
                // L'utilisateur peut-il accéder à cette vente ?
                return $this->utilisateurPeutAccederVente($user, $vente);
                
            } catch (\Exception $e) {
                // Si la vente n'existe pas, laisser passer pour gérer l'erreur 404
                return true;
            }
        }

        return true;
    }

    /**
     * Vérifier si l'utilisateur peut accéder à une vente spécifique
     */
    protected function utilisateurPeutAccederVente(User $user, Vente $vente): bool
    {
        // Admin et gérant peuvent tout voir
        $rolesUtilisateur = $user->roles()->pluck('nom_role')->toArray();
        if (array_intersect(['admin', 'gerant'], $rolesUtilisateur)) {
            return true;
        }

        // L'utilisateur peut voir ses propres ventes
        if ($vente->utilisateur_id === $user->id) {
            return true;
        }

        // Vérifier si l'utilisateur est le vendeur de cette vente
        if ($vente->vendeur_id === $user->id) {
            return true;
        }

        // Vérifier si les utilisateurs partagent la même boutique
        if ($user->utilisateur_id && $vente->utilisateur_id === $user->utilisateur_id) {
            return true;
        }

        return false;
    }
}