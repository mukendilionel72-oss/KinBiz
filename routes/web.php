<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserProfileController;

// =============================================================================
// ROUTES PUBLIQUES (Accès sans authentification)
// =============================================================================

Route::get('/', function () {
    return view('formulaire.login');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =============================================================================
// ROUTES UTILISATEUR AUTHENTIFIÉ - TABLEAU DE BORD PRINCIPAL
// =============================================================================

Route::middleware('auth')->group(function () {
    
    /**
     * TABLEAU DE BORD PRINCIPAL - Route corrigée
     */
    Route::get('/tableau-bord', [DashboardController::class, 'index'])->name('user.dashboard');
    
    /**
     * API pour les données graphiques du tableau de bord
     */
    Route::prefix('tableau-bord')->name('tableau-bord.')->group(function () {
        Route::get('/donnees-graphiques', [DashboardController::class, 'getChartData'])->name('chart.data');
        Route::get('/kpis', [DashboardController::class, 'getKpis'])->name('kpis');
        Route::get('/top-produits', [DashboardController::class, 'getTopProducts'])->name('top.products');
        Route::get('/alertes', [DashboardController::class, 'getAlerts'])->name('alerts');
        Route::get('/activites-recentes', [DashboardController::class, 'getRecentActivities'])->name('recent.activities');
        Route::get('/donnees-financieres', [DashboardController::class, 'getFinancialData'])->name('financial.data');
        Route::get('/etat-stocks', [DashboardController::class, 'getStockStatus'])->name('stock.status');
        Route::get('/performance', [DashboardController::class, 'getPerformanceData'])->name('performance.data');
    });
    
    /**
     * Gestion du profil
     */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});

// =============================================================================
// ROUTES ADMINISTRATION SYSTÈME
// =============================================================================

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // -------------------------------------------------------------------------
    // INFORMATIONS UTILISATEUR
    // -------------------------------------------------------------------------
    
    Route::prefix('utilisateur-info')->name('utilisateurInfo.')->group(function () {
        Route::get('/show/{id}', [SystemController::class, 'showUtilisateurInfo'])->name('show');
        Route::get('/edit/{id}', [SystemController::class, 'editUtilisateurInfo'])->name('edit');
    });

    // -------------------------------------------------------------------------
    // TABLEAU DE BORD ADMIN ET RECHERCHE GLOBALE
    // -------------------------------------------------------------------------
    
    Route::prefix('system')->name('system.')->group(function () {
        // Tableau de bord principal admin
        Route::get('/console', [SystemController::class, 'dashboard'])->name('dashboard');
        
        // Recherche universelle
        Route::get('/search/universal', [SystemController::class, 'searchUniversal'])->name('search.universal');
    });

    // -------------------------------------------------------------------------
    // RECHERCHES SPÉCIFIQUES (API-like)
    // -------------------------------------------------------------------------
    
    Route::prefix('search')->name('search.')->group(function () {
        Route::get('/universal', [SystemController::class, 'searchUniversal'])->name('universal');
        Route::get('/users', [SystemController::class, 'searchUsers'])->name('users');
        Route::get('/roles', [SystemController::class, 'searchRoles'])->name('roles');
        Route::get('/assignations', [SystemController::class, 'searchAssignations'])->name('assignations');
        Route::get('/devises', [SystemController::class, 'searchDevises'])->name('devises');
        Route::get('/categories', [SystemController::class, 'searchCategories'])->name('categories');
        Route::get('/parametres', [SystemController::class, 'searchParametres'])->name('parametres');
    });

    // -------------------------------------------------------------------------
    // GESTION DES PARAMÈTRES SYSTÈME
    // -------------------------------------------------------------------------
    
    Route::prefix('param_systems')->name('paramSystem.')->group(function () {
        // CRUD complet
        Route::get('/create', [SystemController::class, 'createParametres'])->name('create');
        Route::post('/store', [SystemController::class, 'storeParametres'])->name('store');
        Route::get('/show/{id}', [SystemController::class, 'showParametres'])->name('show');
        Route::get('/edit/{id}', [SystemController::class, 'editParametres'])->name('edit');
        Route::put('/update/{paramSystem}', [SystemController::class, 'updateParametres'])->name('update');
        Route::put('/speed/{paramSystem}', [SystemController::class, 'updateSpeedParametres'])->name('update.speed');
        Route::delete('/delete/{paramSystem}', [SystemController::class, 'deleteParametres'])->name('delete');
        
        // Routes API pour paramètres système
        Route::prefix('{paramSystem}')->group(function () {
            Route::delete('/image', [SystemController::class, 'deleteImage'])->name('delete.image');
            Route::post('/reset-defaults', [SystemController::class, 'resetToDefaults'])->name('reset.defaults');
            Route::get('/check-existence', [SystemController::class, 'checkExistence'])->name('check.existence');
            Route::get('/download/{imageType}', [SystemController::class, 'downloadImage'])->name('download.image');
        });
    });

    // -------------------------------------------------------------------------
    // GESTION DES UTILISATEURS
    // -------------------------------------------------------------------------
    
    Route::prefix('utilisateurs')->name('utilisateur.')->group(function () {
        // Création
        Route::get('/formulaire', [SystemController::class, 'create'])->name('form');
        Route::post('/store', [SystemController::class, 'store'])->name('store');
        
        // Gestion individuelle
        Route::prefix('{id}')->group(function () {
            Route::get('/', [SystemController::class, 'show'])->name('show');
            Route::get('/edit', [SystemController::class, 'edit'])->name('edit');
            Route::put('/', [SystemController::class, 'update'])->name('update');
            Route::put('/speed', [SystemController::class, 'updateSpeed'])->name('update.speed');
            Route::delete('/', [SystemController::class, 'delete'])->name('delete');
        });
    });

    // -------------------------------------------------------------------------
    // GESTION DES RÔLES
    // -------------------------------------------------------------------------
    
    Route::prefix('roles')->name('roles.')->group(function () {
        // Création et détection
        Route::get('/formulaire', [SystemController::class, 'createRoles'])->name('formulaire');
        Route::post('/store', [SystemController::class, 'storeRoles'])->name('store');
        Route::post('/detecter-niveau', [SystemController::class, 'detecterNiveauRoles'])->name('detecter-niveau');
        
        // Gestion individuelle
        Route::prefix('{id}')->group(function () {
            Route::get('/', [SystemController::class, 'showRoles'])->name('show');
            Route::get('/edit', [SystemController::class, 'editRoles'])->name('edit');
            Route::put('/', [SystemController::class, 'updateRoles'])->name('update');
            Route::patch('/speed', [SystemController::class, 'updateSpeedRoles'])->name('update-speed');
            Route::delete('/', [SystemController::class, 'deleteRoles'])->name('delete');
        });
    });

    // -------------------------------------------------------------------------
    // GESTION DES ASSIGNATIONS UTILISATEUR-RÔLE
    // -------------------------------------------------------------------------
    
    Route::prefix('utilisateur_roles')->name('utilisateurRole.')->group(function () {
        // Création
        Route::get('/create', [SystemController::class, 'createUtilisateurRole'])->name('create');
        Route::post('/store', [SystemController::class, 'storeUtilisateurRole'])->name('store');
        
        // Gestion individuelle
        Route::prefix('{id}')->group(function () {
            Route::get('/', [SystemController::class, 'showUtilisateurRole'])->name('show');
            Route::get('/edit', [SystemController::class, 'editUtilisateurRole'])->name('edit');
            Route::put('/', [SystemController::class, 'updateUtilisateurRole'])->name('update');
            Route::put('/speed', [SystemController::class, 'updateSpeedUtilisateurRole'])->name('update.speed');
            Route::delete('/', [SystemController::class, 'deleteUtilisateurRole'])->name('delete');
        });
    });

    // -------------------------------------------------------------------------
    // GESTION DES DEVISES
    // -------------------------------------------------------------------------
    
    Route::prefix('devises')->name('devise.')->group(function () {
        // Création
        Route::get('/create', [SystemController::class, 'createDevise'])->name('create');
        Route::post('/store', [SystemController::class, 'storeDevise'])->name('store');
        
        // Gestion individuelle
        Route::prefix('{id}')->group(function () {
            Route::get('/', [SystemController::class, 'showDevise'])->name('show');
            Route::get('/edit', [SystemController::class, 'editDevise'])->name('edit');
            Route::put('/', [SystemController::class, 'updateDevise'])->name('update');
            Route::put('/speed', [SystemController::class, 'updateSpeedDevise'])->name('update.speed');
            Route::delete('/', [SystemController::class, 'deleteDevise'])->name('delete');
            Route::get('/check-deletion', [SystemController::class, 'checkDeviseDeletion'])->name('check.deletion');
        });
    });

    // -------------------------------------------------------------------------
    // GESTION DES CATÉGORIES
    // -------------------------------------------------------------------------
    
    Route::prefix('categories')->name('categorie.')->group(function () {
        // Liste et création
        Route::get('/', [SystemController::class, 'indexCategory'])->name('index');
        Route::get('/create', [SystemController::class, 'createCategory'])->name('create');
        Route::post('/store', [SystemController::class, 'storeCategory'])->name('store');
        
        // Gestion individuelle
        Route::prefix('{id}')->group(function () {
            Route::get('/show', [SystemController::class, 'showCategory'])->name('show');
            Route::get('/edit', [SystemController::class, 'editCategory'])->name('edit');
            Route::put('/update', [SystemController::class, 'updateCategory'])->name('update');
            Route::put('/speed', [SystemController::class, 'updateSpeedCategory'])->name('update.speed');
            Route::delete('/delete', [SystemController::class, 'deleteCategory'])->name('delete');
        });
    });
});

// =============================================================================
// ROUTES API POUR TABLEAU DE BORD (Accessibles en AJAX)
// =============================================================================

Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
    Route::prefix('tableau-bord')->name('tableau-bord.')->group(function () {
        Route::get('/donnees-graphiques', [DashboardController::class, 'getChartData'])->name('chart.data');
        Route::get('/kpis', [DashboardController::class, 'getKpis'])->name('kpis');
        Route::get('/top-produits', [DashboardController::class, 'getTopProducts'])->name('top.products');
        Route::get('/alertes', [DashboardController::class, 'getAlerts'])->name('alerts');
        Route::get('/activites-recentes', [DashboardController::class, 'getRecentActivities'])->name('recent.activities');
        Route::get('/donnees-financieres', [DashboardController::class, 'getFinancialData'])->name('financial.data');
        Route::get('/etat-stocks', [DashboardController::class, 'getStockStatus'])->name('stock.status');
        Route::get('/performance', [DashboardController::class, 'getPerformanceData'])->name('performance.data');
        
        // Routes pour les vues partielles HTML - CORRIGÉES
        Route::get('/alertes-html', function() {
            $utilisateur_id = Auth::id();
            
            // Créer une instance du contrôleur et appeler les méthodes privées via Reflection
            $controller = new DashboardController();
            
            // Utiliser Reflection pour accéder aux méthodes privées
            $reflection = new ReflectionClass($controller);
            
            // Récupérer d'abord la devise
            $getDeviseMethod = $reflection->getMethod('getDeviseSysteme');
            $getDeviseMethod->setAccessible(true);
            $devise = $getDeviseMethod->invoke($controller);
            
            // Appeler getKpisPrincipaux
            $getKpisMethod = $reflection->getMethod('getKpisPrincipaux');
            $getKpisMethod->setAccessible(true);
            $kpis = $getKpisMethod->invoke($controller, $utilisateur_id, false, $devise);
            
            // Appeler getAlertes
            $getAlertesMethod = $reflection->getMethod('getAlertes');
            $getAlertesMethod->setAccessible(true);
            $alertes = $getAlertesMethod->invoke($controller, $utilisateur_id, $kpis);
            
            return view('partials.alertes', [
                'stockEpuise' => $kpis['stockEpuise'] ?? 0,
                'stockFaible' => $kpis['stockFaible'] ?? 0,
                'commandesAttente' => $kpis['commandesAttente'] ?? 0,
                'creditsEnRetard' => $alertes['credits_retard'] ?? 0,
                'suggestionsCommandes' => $alertes['suggestions_commandes'] ?? 0,
                'inventairesEnCours' => $alertes['inventaires_en_cours'] ?? 0,
                'paiementsRetard' => $alertes['paiements_retard'] ?? 0,
            ]);
        })->name('alerts.html');
        
        Route::get('/activites-recentes-html', function() {
            $utilisateur_id = Auth::id();
            
            // Créer une instance du contrôleur et appeler la méthode privée via Reflection
            $controller = new DashboardController();
            
            $reflection = new ReflectionClass($controller);
            
            // Récupérer d'abord la devise
            $getDeviseMethod = $reflection->getMethod('getDeviseSysteme');
            $getDeviseMethod->setAccessible(true);
            $devise = $getDeviseMethod->invoke($controller);
            
            $getActivitesMethod = $reflection->getMethod('getActivitesRecentes');
            $getActivitesMethod->setAccessible(true);
            $activitesRecentes = $getActivitesMethod->invoke($controller, $utilisateur_id, false, $devise);
            
            return view('partials.activites-recentes', [
                'activitesRecentes' => $activitesRecentes ?? [],
                'devise' => $devise,
            ]);
        })->name('recent.activities.html');
    });
});

// Routes pour le profil utilisateur
Route::middleware(['auth'])->group(function () {
    Route::get('/mon-profil', [UserProfileController::class, 'show'])->name('user.profile');
    Route::put('/mon-profil/update', [UserProfileController::class, 'updateProfile'])->name('user.profile.update');
    Route::put('/mon-profil/password', [UserProfileController::class, 'updatePassword'])->name('user.password.update');
});

// =============================================================================
// ROUTES DE FALLBACK ET ERREURS
// =============================================================================
Route::fallback(function () {
    // Utiliser une redirection 302 temporaire vers /Error-page
    return redirect('/Error-page');
});

Route::get('/Error-page', function () {
    return response()->view('KinbizComponents.ErrorPage', [], 404);
});