<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commande extends Model
{
    protected $table = 'commandes';
    
    /**
     * Les attributs qui sont mass assignable.
     */
    protected $fillable = [
        'utilisateur_id',
        'fournisseur_id',
        'numero_commande',
        'date_commande',
        'date_livraison_prevue',
        'statut_commande',
        'mode_creation',
        'notes'
    ];
    
    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date_commande' => 'date',
        'date_livraison_prevue' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    /**
     * Les valeurs par défaut pour les attributs du modèle.
     */
    protected $attributes = [
        'statut_commande' => 'en_attente',
        'mode_creation' => 'manuel'
    ];
    
    /**
     * RELATIONS
     */
    
    /**
     * Utilisateur qui a créé la commande
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }
    
    /**
     * Fournisseur de la commande
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }
    
    /**
     * Lignes de la commande
     */
    public function lignesCommande(): HasMany
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }
    
    /**
     * Achats liés à cette commande
     */
    public function achats(): HasMany
    {
        return $this->hasMany(Achat::class, 'commande_id');
    }
    
    /**
     * Mouvements de stock liés à cette commande
     */
    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementsStock::class, 'commande_id');
    }
    
    /**
     * SCOPES
     */
    
    /**
     * Scope pour les commandes en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut_commande', 'en_attente');
    }
    
    /**
     * Scope pour les commandes confirmées
     */
    public function scopeConfirmees($query)
    {
        return $query->where('statut_commande', 'confirmee');
    }
    
    /**
     * Scope pour les commandes livrées
     */
    public function scopeLivrees($query)
    {
        return $query->where('statut_commande', 'livree');
    }
    
    /**
     * Scope pour les commandes annulées
     */
    public function scopeAnnulees($query)
    {
        return $query->where('statut_commande', 'annulee');
    }
    
    /**
     * Scope pour les commandes automatiques
     */
    public function scopeAutomatiques($query)
    {
        return $query->where('mode_creation', 'auto');
    }
    
    /**
     * Scope pour les commandes manuelles
     */
    public function scopeManuelles($query)
    {
        return $query->where('mode_creation', 'manuel');
    }
    
    /**
     * Scope pour les commandes par date
     */
    public function scopeParDate($query, $date)
    {
        return $query->where('date_commande', $date);
    }
    
    /**
     * Scope pour les commandes en retard de livraison
     */
    public function scopeEnRetard($query)
    {
        return $query->where('date_livraison_prevue', '<', now())
                    ->whereIn('statut_commande', ['en_attente', 'confirmee', 'livree_partiellement']);
    }
    
    /**
     * ACCESSORS (GETTERS)
     */
    
    /**
     * Vérifie si la commande peut être modifiée
     */
    public function getPeutEtreModifieeAttribute(): bool
    {
        return in_array($this->statut_commande, ['en_attente', 'confirmee']);
    }
    
    /**
     * Vérifie si la commande peut être annulée
     */
    public function getPeutEtreAnnuleeAttribute(): bool
    {
        return in_array($this->statut_commande, ['en_attente', 'confirmee']);
    }
    
    /**
     * Calcule le montant total de la commande
     */
    public function getMontantTotalAttribute(): float
    {
        return $this->lignesCommande->sum(function($ligne) {
            return $ligne->quantite_commandee * $ligne->prix_unitaire_prevue;
        });
    }
    
    /**
     * Calcule la quantité totale commandée
     */
    public function getQuantiteTotaleAttribute(): int
    {
        return $this->lignesCommande->sum('quantite_commandee');
    }
    
    /**
     * Vérifie si la commande est en retard
     */
    public function getEstEnRetardAttribute(): bool
    {
        return $this->date_livraison_prevue && 
               $this->date_livraison_prevue < now() &&
               in_array($this->statut_commande, ['en_attente', 'confirmee', 'livree_partiellement']);
    }
    
    /**
     * Retourne le nombre de jours de retard
     */
    public function getJoursRetardAttribute(): ?int
    {
        if (!$this->est_en_retard) {
            return null;
        }
        
        return now()->diffInDays($this->date_livraison_prevue);
    }
    
    /**
     * Vérifie si la commande est partiellement livrée
     */
    public function getEstPartiellementLivreeAttribute(): bool
    {
        if ($this->lignesCommande->isEmpty()) {
            return false;
        }
        
        return $this->lignesCommande->contains(function($ligne) {
            return $ligne->quantite_livree > 0 && 
                   $ligne->quantite_livree < $ligne->quantite_commandee;
        });
    }
    
    /**
     * Calcule le pourcentage de livraison
     */
    public function getPourcentageLivraisonAttribute(): float
    {
        $totalCommandee = $this->lignesCommande->sum('quantite_commandee');
        $totalLivree = $this->lignesCommande->sum('quantite_livree');
        
        if ($totalCommandee == 0) {
            return 0;
        }
        
        return ($totalLivree / $totalCommandee) * 100;
    }
    
    /**
     * MUTATORS (SETTERS)
     */
    
    /**
     * Formate le numéro de commande en majuscules
     */
    public function setNumeroCommandeAttribute($value)
    {
        $this->attributes['numero_commande'] = strtoupper($value);
    }
    
    /**
     * MÉTHODES D'ACTION
     */
    
    /**
     * Marquer la commande comme confirmée
     */
    public function confirmer(): bool
    {
        if ($this->statut_commande === 'en_attente') {
            $this->statut_commande = 'confirmee';
            return $this->save();
        }
        
        return false;
    }
    
    /**
     * Marquer la commande comme annulée
     */
    public function annuler(string $raison = null): bool
    {
        if ($this->peut_etre_annulee) {
            $this->statut_commande = 'annulee';
            if ($raison) {
                $this->notes = ($this->notes ? $this->notes . "\n" : '') . 
                              "Annulée le " . now()->format('d/m/Y') . " : " . $raison;
            }
            return $this->save();
        }
        
        return false;
    }
    
    /**
     * Marquer la commande comme livrée
     */
    public function marquerCommeLivree(): bool
    {
        if (in_array($this->statut_commande, ['confirmee', 'livree_partiellement'])) {
            $this->statut_commande = 'livree';
            return $this->save();
        }
        
        return false;
    }
    
    /**
     * Générer un nouveau numéro de commande automatique
     */
    public static function genererNumeroCommande(): string
    {
        $prefix = 'CMD-' . date('Ymd') . '-';
        $lastCommande = self::where('numero_commande', 'like', $prefix . '%')
                           ->orderBy('id', 'desc')
                           ->first();
        
        if ($lastCommande) {
            $lastNumber = intval(substr($lastCommande->numero_commande, strlen($prefix)));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Vérifier si le numéro de commande existe déjà
     */
    public static function numeroExiste(string $numero): bool
    {
        return self::where('numero_commande', $numero)->exists();
    }
    
    /**
     * Récupérer les commandes nécessitant une action
     */
    public static function necessitantAction()
    {
        return self::enAttente()
                  ->orWhere->enRetard()
                  ->orderBy('date_livraison_prevue')
                  ->get();
    }
}