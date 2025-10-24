<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccesFinances
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Seuls admin et gérant ont accès aux finances
        $rolesAutorises = ['admin', 'gerant'];
        
        if (!$user || !in_array($user->role, $rolesAutorises)) {
            return redirect()->route('tableau.bord')
                             ->with('erreur', 'Accès réservé aux administrateurs et gérants');
        }

        // Vérifier si le module finances est activé
        if ($user->boutique && !$user->boutique->module_finances_actif) {
            return redirect()->route('boutique.configuration')
                             ->with('warning', 'Le module finances n\'est pas activé');
        }

        return $next($request);
    }
}