<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionIsSaved
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // 🔥 FORCER LA SAUVEGARDE DE LA SESSION APRÈS LA RÉPONSE
        if (session()->isStarted()) {
            session()->save();
        }
        
        return $response;
    }
}