<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissionLevel
{
    public function handle(Request $request, Closure $next, $minLevel): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('public.login');
        }

        // Récupérer le niveau max de l'utilisateur
        $userMaxLevel = $user->roles->max('niveau_permission') ?? 1;
        
        if ($userMaxLevel < (int)$minLevel) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Accès refusé. Niveau de permission insuffisant.',
                    'required_level' => $minLevel,
                    'user_level' => $userMaxLevel
                ], 403);
            }
            
            return redirect()->route('user.dashboard')
                ->with('error', 'Accès refusé. Niveau de permission insuffisant.');
        }

        return $next($request);
    }
}