<?php

namespace App\Models;

use App\Helpers\PermissionHelper;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nom',
        'email',
        'mot_de_passe',
        'nom_boutique',
        'telephone',
        'indicatif',
        'adresse',
        'imageUrl',
        'poste',
        'departement',
        'date_embauche',
        'type_contrat',
        'statut',
        'remember_token',
        'derniere_connexion'
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date_embauche' => 'date',
        'derniere_connexion' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    /**
     * =========================================================================
     * 🎯 MÉTHODES POUR L'AUTHENTIFICATION LARAVEL
     * =========================================================================
     */

    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    public function getAuthIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    public function getRememberToken(): ?string
    {
        return $this->remember_token;
    }

    public function setRememberToken($value): void
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName(): string
    {
        return 'remember_token';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->email;
    }

    public function sendPasswordResetNotification($token): void
    {
        // À implémenter si nécessaire
    }

    /**
     * =========================================================================
     * 🎯 RELATIONS
     * =========================================================================
     */

    /**
     * Relation many-to-many avec les rôles - CORRIGÉE (utilisateur_role au singulier)
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'utilisateur_role', 'utilisateur_id', 'role_id')
                    ->withTimestamps();
    }

    public function achats(): HasMany
    {
        return $this->hasMany(Achat::class, 'utilisateur_id');
    }
    
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'utilisateur_id');
    }
    
    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class, 'utilisateur_id');
    }
    
    public function fournisseurs(): HasMany
    {
        return $this->hasMany(Fournisseur::class, 'utilisateur_id');
    }
    
    public function mouvementsStocks(): HasMany
    {
        return $this->hasMany(MouvementsStock::class, 'utilisateur_id');
    }
    
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'utilisateur_id');
    }
    
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'utilisateur_id');
    }
    
    public function utilisateurRoles(): HasMany
    {
        return $this->hasMany(UtilisateurRole::class, 'utilisateur_id');
    }
    
    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class, 'utilisateur_id');
    }
    
    public function vueStocksAlertes(): HasMany
    {
        return $this->hasMany(VueStocksAlerte::class, 'utilisateur_id');
    }
    
    public function vueTableauBords(): HasMany
    {
        return $this->hasMany(VueTableauBord::class, 'utilisateur_id');
    }

    /**
     * =========================================================================
     * 🎯 SYSTÈME DE PERMISSIONS
     * =========================================================================
     */

    public function getNiveauPermissionMaxAttribute(): int
    {
        return $this->roles->max('niveau_permission') ?? 1;
    }

    public function aNiveauPermission(int $niveauMinimum): bool
    {
        return $this->niveau_permission_max >= $niveauMinimum;
    }

    public function getNomsRolesAttribute(): array
    {
        return $this->roles->pluck('nom_role')->toArray();
    }

    public function aRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles->contains('nom_role', $role);
        }

        if (is_int($role)) {
            return $this->roles->contains('id', $role);
        }

        if ($role instanceof Role) {
            return $this->roles->contains('id', $role->id);
        }

        return false;
    }

    public function aUnDesRoles($roles): bool
    {
        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->aRole($role)) {
                    return true;
                }
            }
            return false;
        }

        return $this->aRole($roles);
    }

    /**
     * 🔥 Vérifie si l'utilisateur est un administrateur
     */
    public function isAdmin(): bool
    {
        return $this->aRole('admin') || 
               $this->aRole('administrateur') || 
               $this->aRole('superadmin') ||
               $this->niveau_permission_max >= 5; // Niveau maximum
    }

    /**
     * 🔥 Vérifie si l'utilisateur est un gérant
     */
    public function isGerant(): bool
    {
        return $this->aRole('gerant') || 
               $this->aRole('gérant') || 
               $this->aRole('manager') ||
               $this->niveau_permission_max >= 4; // Niveau avancé
    }

    public function getBadgeNiveauAttribute(): array
    {
        $niveau = $this->niveau_permission_max;
        
        $couleurs = [
            1 => 'danger',
            2 => 'warning', 
            3 => 'info',
            4 => 'primary',
            5 => 'success'
        ];

        $descriptions = [
            1 => 'Accès limité',
            2 => 'Accès standard',
            3 => 'Accès étendu', 
            4 => 'Accès avancé',
            5 => 'Accès complet'
        ];

        return [
            'niveau' => $niveau,
            'couleur' => $couleurs[$niveau] ?? 'secondary',
            'description' => $descriptions[$niveau] ?? 'Niveau non défini',
            'etoiles' => str_repeat('⭐', $niveau) . str_repeat('☆', 5 - $niveau)
        ];
    }

    public function scopeAvecNiveauMinimum($query, int $niveauMinimum)
    {
        return $query->whereHas('roles', function($q) use ($niveauMinimum) {
            $q->where('niveau_permission', '>=', $niveauMinimum);
        });
    }

    public function scopeAvecNiveau($query, int $niveau)
    {
        return $query->whereHas('roles', function($q) use ($niveau) {
            $q->where('niveau_permission', $niveau);
        });
    }

    /**
     * 🔥 Scope pour les administrateurs
     */
    public function scopeAdmin($query)
    {
        return $query->whereHas('roles', function($q) {
            $q->whereIn('nom_role', ['admin', 'administrateur', 'superadmin'])
              ->orWhere('niveau_permission', '>=', 5);
        });
    }

    /**
     * 🔥 Scope pour les gérants
     */
    public function scopeGerant($query)
    {
        return $query->whereHas('roles', function($q) {
            $q->whereIn('nom_role', ['gerant', 'gérant', 'manager'])
              ->orWhere('niveau_permission', '>=', 4);
        });
    }

    private function getDefaultPermissions(): array
    {
        $niveau = $this->niveau_permission_max;
        
        $permissions = [
            'dashboard' => $niveau >= 1,
            'produits' => $niveau >= 1,
            'categories' => $niveau >= 2,
            'ventes' => $niveau >= 2,
            'achats' => $niveau >= 3,
            'fournisseurs' => $niveau >= 3,
            'rapports' => $niveau >= 4,
            'utilisateurs' => $niveau >= 4,
            'parametres' => $niveau >= 5,
            'administration' => $niveau >= 5,
        ];
        
        return $permissions;
    }

    public function peutAcceder(string $nomRoute): bool
    {
        $routePermissions = [
            'admin.system.dashboard' => $this->niveau_permission_max >= 1,
            'admin.categorie.index' => $this->niveau_permission_max >= 2,
            'admin.utilisateur.form' => $this->niveau_permission_max >= 4,
            'admin.roles.formulaire' => $this->niveau_permission_max >= 5,
        ];
        
        return $routePermissions[$nomRoute] ?? true;
    }

    public function peutVoir(string $page): bool
    {
        return $this->niveau_permission_max >= $this->getRequiredLevelForPage($page);
    }

    public function aRestriction(string $restriction): bool
    {
        return false;
    }

    private function getRequiredLevelForPage(string $page): int
    {
        $levels = [
            'dashboard' => 1,
            'produits' => 1,
            'categories' => 2,
            'ventes' => 2,
            'clients' => 2,
            'achats' => 3,
            'fournisseurs' => 3,
            'stock' => 3,
            'rapports' => 4,
            'finances' => 4,
            'utilisateurs' => 5,
            'parametres' => 5,
            'administration' => 5,
        ];
        
        return $levels[$page] ?? 1;
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES EXISTANTES
     * =========================================================================
     */

    public function hasRole($role): bool
    {
        return $this->aRole($role);
    }

    public function hasAnyRole($roles): bool
    {
        return $this->aUnDesRoles($roles);
    }

    public function scopeActif($query)
    {
        return $query->where('statut', 'ACTIF');
    }

    public function scopeInactif($query)
    {
        return $query->where('statut', 'INACTIF');
    }

    public function scopeEnConge($query)
    {
        return $query->where('statut', 'CONGE');
    }

    public function getTelephoneCompletAttribute(): string
    {
        if ($this->indicatif && $this->telephone) {
            return $this->indicatif . ' ' . $this->telephone;
        }
        
        return $this->telephone ?? '';
    }

    public function getDureeEntrepriseAttribute(): string
    {
        if (!$this->date_embauche) {
            return 'Non définie';
        }

        $embauche = \Carbon\Carbon::parse($this->date_embauche);
        $now = now();
        
        $totalMois = $embauche->diffInMonths($now);
        $annees = intval($totalMois / 12);
        $mois = $totalMois % 12;

        if ($annees == 0 && $mois == 0) {
            return 'Moins d\'un mois';
        }

        if ($annees == 0) {
            return $mois . ' mois';
        }

        if ($mois == 0) {
            return $annees . ' an' . ($annees > 1 ? 's' : '');
        }

        return $annees . ' an' . ($annees > 1 ? 's' : '') . ' et ' . $mois . ' mois';
    }

    /**
     * =========================================================================
     * 🎯 MÉTHODES POUR LE DASHBOARD
     * =========================================================================
     */

    /**
     * 🔥 Vérifie si l'utilisateur peut voir toutes les données (admin/gerant)
     */
    public function peutVoirToutesDonnees(): bool
    {
        return $this->isAdmin() || $this->isGerant();
    }

    /**
     * 🔥 Récupère l'ID utilisateur pour les requêtes filtrées
     */
    public function getIdPourRequetes(): mixed
    {
        return $this->peutVoirToutesDonnees() ? null : $this->id;
    }

    /**
     * 🔥 Vérifie les permissions pour l'accès aux données
     */
    public function peutAccederDonneesUtilisateur($utilisateurId): bool
    {
        return $this->isAdmin() || $this->id == $utilisateurId;
    }
}