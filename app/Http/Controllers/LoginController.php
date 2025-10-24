<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // =========================================================================
    // AFFICHAGE DES FORMULAIRES
    // =========================================================================

    /**
     * Affiche le formulaire de connexion
     */
    public function showLoginForm()
    {
        // Vérifier si l'utilisateur est déjà connecté avec Auth
        if (Auth::check()) {
            return redirect()->route('admin.system.dashboard')->with('info', 'Vous êtes déjà connecté.');
        }
        
        return view('formulaire.login');
    }

    // =========================================================================
    // TRAITEMENT DE LA CONNEXION
    // =========================================================================

    /**
     * Traite la tentative de connexion
     */
    public function login(Request $request)
    {
        // Limitation des tentatives de connexion
        if ($this->hasTooManyLoginAttempts($request)) {
            $seconds = $this->availableIn($request);
            return back()->withErrors([
                'email' => 'Trop de tentatives de connexion. Veuillez réessayer dans '.$seconds.' secondes.'
            ])->withInput($request->except('mot_de_passe'));
        }

        $this->incrementLoginAttempts($request);

        // Validation des données
        $validated = $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required|string'
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'mot_de_passe.required' => 'Le mot de passe est obligatoire.'
        ]);

        try {
            // RECHERCHE DE L'UTILISATEUR
            $utilisateur = Utilisateur::where('email', $validated['email'])->first();

            if (!$utilisateur) {
                return back()->withErrors([
                    'email' => 'Identifiants incorrects.'
                ])->withInput($request->except('mot_de_passe'));
            }

            if ($utilisateur->statut !== 'ACTIF') {
                return back()->withErrors([
                    'email' => 'Votre compte est désactivé. Veuillez contacter votre administrateur.'
                ])->withInput($request->except('mot_de_passe'));
            }

            // VÉRIFICATION DU MOT DE PASSE
            $passwordValid = false;
            
            if (Hash::needsRehash($utilisateur->mot_de_passe)) {
                // Mot de passe en texte brut
                $passwordValid = ($utilisateur->mot_de_passe === $validated['mot_de_passe']);
                if ($passwordValid) {
                    // Hasher le mot de passe
                    $utilisateur->update([
                        'mot_de_passe' => Hash::make($validated['mot_de_passe'])
                    ]);
                }
            } else {
                // Mot de passe hashé
                $passwordValid = Hash::check($validated['mot_de_passe'], $utilisateur->mot_de_passe);
            }

            if (!$passwordValid) {
                return back()->withErrors([
                    'email' => 'Le mot de passe est incorrect.'
                ])->withInput($request->except('mot_de_passe'));
            }

            // CONNEXION AVEC LE SYSTÈME D'AUTHENTIFICATION LARAVEL
            Auth::login($utilisateur, $request->boolean('remember'));

            // Journalisation et mise à jour
            $this->logUserConnection($utilisateur, $request);
            $this->updateLastConnection($utilisateur);

            // Réinitialiser le limiteur
            $this->clearLoginAttempts($request);

            // Redirection vers le dashboard admin
            return redirect()->route('user.dashboard')->with([
                'success' => 'Connexion réussie ! Bienvenue ' . $utilisateur->nom . '!'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur de connexion: ' . $e->getMessage(), [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            
            return back()->withErrors([
                'email' => 'Une erreur technique est survenue. Veuillez contacter votre administrateur.'
            ])->withInput($request->except('mot_de_passe'));
        }
    }

    // =========================================================================
    // MÉTHODES DE RATE LIMITING
    // =========================================================================

    protected function hasTooManyLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        return Cache::get($key, 0) >= 5;
    }

    protected function incrementLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, 60);
        
        if ($attempts === 1) {
            Cache::put($key . ':timer', now()->timestamp, 60);
        }
    }

    protected function availableIn(Request $request)
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0);
        
        if ($attempts >= 5) {
            $lastAttempt = Cache::get($key . ':timer', now()->timestamp);
            $remaining = 60 - (now()->timestamp - $lastAttempt);
            return max(1, $remaining);
        }
        
        return 0;
    }

    protected function clearLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        Cache::forget($key);
        Cache::forget($key . ':timer');
    }

    protected function throttleKey(Request $request)
    {
        return 'login_attempts:' . md5($request->email . '|' . $request->ip());
    }

    // =========================================================================
    // JOURNALISATION ET MISE À JOUR
    // =========================================================================

    private function logUserConnection($utilisateur, $request)
    {
        if (Schema::hasTable('connexion_logs')) {
            try {
                DB::table('connexion_logs')->insert([
                    'utilisateur_id' => $utilisateur->id,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'login_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur journalisation connexion: ' . $e->getMessage());
            }
        }
    }

    private function updateLastConnection($utilisateur)
    {
        try {
            $utilisateur->update([
                'derniere_connexion' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour dernière connexion: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // DÉCONNEXION
    // =========================================================================

    public function logout(Request $request)
    {
        // Déconnexion avec le système Laravel
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with([
            'success' => 'Vous avez été déconnecté avec succès.'
        ]);
    }

    // =========================================================================
    // MÉTHODES STATIQUES - COMPATIBILITÉ (à supprimer progressivement)
    // =========================================================================

    /**
     * @deprecated Utiliser Auth::check() à la place
     */
    public static function check()
    {
        return Auth::check();
    }

    /**
     * @deprecated Utiliser Auth::id() à la place
     */
    public static function id()
    {
        return Auth::id();
    }

    /**
     * @deprecated Utiliser Auth::user() à la place
     */
    public static function user()
    {
        return Auth::user();
    }

    /**
     * @deprecated Utiliser Auth::user()->name à la place
     */
    public static function name()
    {
        return Auth::user() ? Auth::user()->nom : null;
    }

    /**
     * @deprecated Ne plus utiliser
     */
    public static function data()
    {
        return Auth::user();
    }
}