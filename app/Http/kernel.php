<?php

namespace App\Http;

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EnsureSessionIsSaved;
use Illuminate\Session\Middleware\StartSession;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
 
    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        // Groupes personnalisés KinBiz
        'admin' => [
            'web',
            'auth.custom', // Utilise notre middleware personnalisé
            'role:admin,gerant',
            'boutique.active',
        ],

        'vendeur' => [
            'web',
            'auth.custom', // Utilise notre middleware personnalisé
            'role:vendeur,caissier',
            'acces.ventes',
        ],

        'stock' => [
            'web',
            'auth.custom', // Utilise notre middleware personnalisé
            'acces.stock',
        ],

        'finances' => [
            'web',
            'auth.custom', // Utilise notre middleware personnalisé
            'acces.finances',
        ],

        // Nouveau groupe pour notre système d'authentification
        'auth.kinbiz' => [
            'web',
            'auth.custom',
        ],
    ];
        protected $middleware = [
        // ... autres middlewares
        \App\Http\Middleware\EnsureSessionIsSaved::class,
    ];
    /**
     * The application's middleware aliases.
     *
     * Aliases may be used instead of class names to conveniently assign middleware to routes and groups.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
    'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
    'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
    'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
    'can' => \Illuminate\Auth\Middleware\Authorize::class,
    'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
    'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    
    // TES MIDDLEWARES PERSONNALISÉS
    'auth.custom' => \App\Http\Middleware\CheckAuth::class,
    'level' => \App\Http\Middleware\CheckPermissionLevel::class, // ← AJOUTER CETTE LIGNE
];
}