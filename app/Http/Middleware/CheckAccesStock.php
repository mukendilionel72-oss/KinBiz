<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccesStock
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Vérifier les permissions d'accès au stock
        $rolesAutorises = ['admin', 'gerant', 'vendeur'];
        
        if (!$user || !in_array($user->role, $rolesAutorises)) {
            return redirect()->route('acces.refuse')
                             ->with('erreur', 'Vous n\'avez pas accès à la gestion des stocks');
        }

        // Vérifier si la boutique a accès au module stock
        if ($user->boutique && !$user->boutique->module_stock_actif) {
            return redirect()->route('boutique.configuration')
                             ->with('warning', 'Le module stock n\'est pas activé pour votre boutique');
        }

        return $next($request);
    }
}