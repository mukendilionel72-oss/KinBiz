<?php

namespace App\Console;

use App\Http\Middleware\CheckAuth;
use App\Console\Commands\MakeCrudCommand;
use App\Console\Commands\MakeEntityCommand;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\MakeServiceCommand;
use App\Http\Middleware\CheckPermissionLevel;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Commandes personnalisées KinBiz
     */
    protected $commands = [
        // Vos commandes existantes
        Commands\GenererModeles::class,
        
        // Ajoutez d'autres commandes KinBiz ici
        // Commands\RapportVentesQuotidien::class,
        // Commands\AlertesStock::class,
        // Commands\BackupAutomatique::class,
    ];
 protected $middlewareAliases = [
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Middleware personnalisés KinBiz
        'role' => \App\Http\Middleware\CheckRole::class,
        'boutique.active' => \App\Http\Middleware\CheckBoutiqueActive::class,
        'acces.stock' => \App\Http\Middleware\CheckAccesStock::class,
        'acces.ventes' => \App\Http\Middleware\CheckAccesVentes::class,
        'acces.finances' => \App\Http\Middleware\CheckAccesFinances::class,
        'boutique.limits' => \App\Http\Middleware\CheckBoutiqueLimits::class,
        
        // AJOUTEZ NOTRE NOUVEAU MIDDLEWARE
        'auth.custom' => CheckAuth::class,
         'level' => CheckPermissionLevel::class, // ← AJOUTER
    ];
    /**
     * Définir le planning des tâches KinBiz
     */
    protected function schedule(Schedule $schedule): void
    {
        // ✅ VOTRE COMMANDE GenererModeles
        $schedule->command('make:modeles --relations --force')
                 ->weekly()                          // Une fois par semaine
                 ->sundays()                         // Le dimanche
                 ->at('03:00')                       // À 3h du matin
                 ->environments(['production'])      // Seulement en production
                 ->emailOutputTo('admin@kinbiz.com') // Notification par email
                 ->description('Génération automatique des modèles avec relations');

        // Tâches métier KinBiz
        $schedule->command('kinbiz:rapport-quotidien')
                 ->dailyAt('18:00')
                 ->description('Rapport quotidien des ventes');

        $schedule->command('kinbiz:alertes-stock')
                 ->weekdays()
                 ->at('09:00')
                 ->description('Vérification des alertes stock');

        $schedule->command('kinbiz:backup')
                 ->dailyAt('00:00')
                 ->description('Sauvegarde automatique de la base');

        // Nettoyage automatique
        $schedule->command('kinbiz:nettoyer-anciennes-ventes')
                 ->monthlyOn(1, '02:00')
                 ->description('Nettoyage des ventes anciennes');

        // Tâche de maintenance
        $schedule->command('cache:clear')
                 ->weekly()
                 ->sundays()
                 ->at('04:00')
                 ->description('Nettoyage du cache');

        $schedule->command('config:clear')
                 ->weekly()
                 ->sundays()
                 ->at('04:05')
                 ->description('Nettoyage de la configuration');
    }

    /**
     * Enregistrer les commandes de l'application
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

         // Enregistrement manuel des commandes EsperoSoft
        $this->getArtisan()->add(new MakeEntityCommand());
        $this->getArtisan()->add(new MakeCrudCommand());
        $this->getArtisan()->add(new MakeServiceCommand());
        require base_path('routes/console.php');
    }

    /**
     * Configuration du temps d'exécution des commandes
     */
    protected function bootstrappers(): array
    {
        return array_merge(
            parent::bootstrappers(),
            [
                // Augmenter le temps d'exécution pour les grosses commandes
                \Illuminate\Foundation\Bootstrap\SetRequestForConsole::class,
            ]
        );
    }
}