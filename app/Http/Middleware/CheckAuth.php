<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier Auth Laravel NATIF + session personnalisée
        if (Auth::check() || $this->checkCustomSession()) {
            return $next($request);
        }

        return redirect()->route('login')->with([
            'error' => 'Veuillez vous connecter pour accéder à cette page.'
        ]);
    }

    private function checkCustomSession(): bool
    {
        return session()->has('user') && 
               session('user.logged_in') === true && 
               !empty(session('user.id'));
    }
}