<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $nom_role
 * @property string|null $description
 * @property int|null $niveau_permission
 * @property array<array-key, mixed>|null $regles_acces
 * @property array<array-key, mixed>|null $mots_cles
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $description_permissions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Utilisateur> $utilisateurs
 * @property-read int|null $utilisateurs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereMotsCles($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereNiveauPermission($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereNomRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereReglesAcces($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Role extends Model
{
    protected $fillable = [
        'nom_role', 
        'description', 
        'niveau_permission',
        'regles_acces', // JSON pour les règles dynamiques
        'mots_cles' // Pour la détection automatique
    ];

    protected $casts = [
        'regles_acces' => 'array',
        'mots_cles' => 'array'
    ];

    /**
     * Détection automatique du niveau de permission basée sur le nom du rôle
     */
    public function getNiveauPermissionAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Détection automatique basée sur les mots-clés
        return $this->detecterNiveauPermission();
    }

    /**
     * Détection intelligente du niveau de permission
     */
    private function detecterNiveauPermission(): int
    {
        $nomRole = strtolower($this->nom_role);
        
        // Règles de détection automatique
        $regles = [
            // Niveau 5 - Administration complète
            5 => ['admin', 'administrateur', 'superadmin', 'owner', 'propriétaire', 'directeur', 'ceo', 'gérant principal'],
            
            // Niveau 4 - Gestion opérationnelle
            4 => ['manager', 'gérant', 'superviseur', 'chef', 'responsable', 'coordinateur', 'supervisor'],
            
            // Niveau 3 - Accès étendu
            3 => ['commercial', 'vendeur senior', 'conseiller', 'technicien', 'specialiste', 'analyste'],
            
            // Niveau 2 - Accès standard
            2 => ['vendeur', 'caissier', 'assistant', 'operateur', 'agent', 'employé'],
            
            // Niveau 1 - Accès limité
            1 => ['stagiaire', 'apprenti', 'temporaire', 'consultant', 'externe']
        ];

        foreach ($regles as $niveau => $mots) {
            foreach ($mots as $mot) {
                if (str_contains($nomRole, $mot)) {
                    return $niveau;
                }
            }
        }

        // Par défaut : niveau 2 (accès standard)
        return 2;
    }

    /**
     * Description automatique des permissions
     */
    public function getDescriptionPermissionsAttribute(): string
    {
        $niveau = $this->niveau_permission;
        
        $descriptions = [
            1 => 'Accès limité - Consultation basique uniquement',
            2 => 'Accès standard - Opérations quotidiennes',
            3 => 'Accès étendu - Gestion de département',
            4 => 'Accès avancé - Supervision et rapports',
            5 => 'Accès complet - Administration système'
        ];

        return $descriptions[$niveau] ?? 'Accès standard';
    }

    /**
     * Règles d'accès dynamiques basées sur le niveau
     */
    public function getReglesAccesAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return $this->genererReglesParDefaut();
    }

    /**
     * Génération automatique des règles d'accès
     */
    private function genererReglesParDefaut(): array
    {
        $niveau = $this->niveau_permission;

        $reglesParNiveau = [
            1 => [ // Accès limité
                'voir_ventes' => true,
                'voir_stock' => true,
                'modifier_donnees' => false,
                'gerer_utilisateurs' => false,
                'acces_finances' => false,
                'parametres_systeme' => false
            ],
            2 => [ // Accès standard
                'voir_ventes' => true,
                'creer_ventes' => true,
                'voir_stock' => true,
                'modifier_stock' => true,
                'gerer_utilisateurs' => false,
                'acces_finances' => true,
                'parametres_systeme' => false
            ],
            3 => [ // Accès étendu
                'voir_ventes' => true,
                'creer_ventes' => true,
                'modifier_ventes' => true,
                'gerer_stock' => true,
                'gerer_produits' => true,
                'voir_finances' => true,
                'gerer_utilisateurs' => false,
                'parametres_systeme' => false
            ],
            4 => [ // Accès avancé
                'voir_ventes' => true,
                'creer_ventes' => true,
                'modifier_ventes' => true,
                'gerer_stock' => true,
                'gerer_produits' => true,
                'gerer_finances' => true,
                'gerer_utilisateurs' => true,
                'voir_rapports' => true,
                'parametres_systeme' => false
            ],
            5 => [ // Accès complet
                'voir_ventes' => true,
                'creer_ventes' => true,
                'modifier_ventes' => true,
                'gerer_stock' => true,
                'gerer_produits' => true,
                'gerer_finances' => true,
                'gerer_utilisateurs' => true,
                'voir_rapports' => true,
                'parametres_systeme' => true,
                'administration' => true
            ]
        ];

        return $reglesParNiveau[$niveau] ?? $reglesParNiveau[2];
    }

    /**
     * Vérification d'une permission spécifique
     */
    public function peut(string $permission): bool
    {
        return $this->regles_acces[$permission] ?? false;
    }

    /**
     * Relation avec les utilisateurs
     */
    public function utilisateurs(): BelongsToMany
    {
        return $this->belongsToMany(Utilisateur::class, 'utilisateur_role');
    }
}