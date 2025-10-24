<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class LigneCommande extends Model
{
    protected $table = 'lignes_commande';
    
    /**
     * Les attributs qui sont mass assignable.
     */
    protected $fillable = [
        'commande_id',
        'produit_id',
        'quantite_commandee',
        'prix_unitaire_prevue',
        'quantite_livree',
        'prix_unitaire_reel'
    ];
    
    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'prix_unitaire_prevue' => 'decimal:2',
        'prix_unitaire_reel' => 'decimal:2',
        'quantite_commandee' => 'integer',
        'quantite_livree' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    /**
     * Les valeurs par défaut pour les attributs du modèle.
     */
    protected $attributes = [
        'quantite_livree' => 0
    ];
    
    /**
     * RELATIONS
     */
    
    /**
     * Commande parente
     */
    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }
    
    /**
     * Produit de la ligne de commande
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
    
    /**
     * SCOPES
     */
    
    /**
     * Scope pour les lignes non livrées
     */
    public function scopeNonLivrees($query)
    {
        return $query->where('quantite_livree', 0)
                    ->orWhereNull('quantite_livree');
    }
    
    /**
     * Scope pour les lignes partiellement livrées
     */
    public function scopePartiellementLivrees($query)
    {
        return $query->where('quantite_livree', '>', 0)
                    ->whereColumn('quantite_livree', '<', 'quantite_commandee');
    }
    
    /**
     * Scope pour les lignes complètement livrées
     */
    public function scopeCompletementLivrees($query)
    {
        return $query->whereColumn('quantite_livree', '>=', 'quantite_commandee');
    }
    
    /**
     * Scope pour les lignes en attente de livraison
     */
    public function scopeEnAttenteLivraison($query)
    {
        return $query->where(function($q) {
            $q->whereColumn('quantite_livree', '<', 'quantite_commandee')
              ->orWhereNull('quantite_livree');
        });
    }
    
    /**
     * Scope pour les lignes d'une commande spécifique
     */
    public function scopeDeCommande($query, $commandeId)
    {
        return $query->where('commande_id', $commandeId);
    }
    
    /**
     * Scope pour les lignes d'un produit spécifique
     */
    public function scopeDeProduit($query, $produitId)
    {
        return $query->where('produit_id', $produitId);
    }
    
    /**
     * ACCESSORS (GETTERS)
     */
    
    /**
     * Calcule le montant prévu de la ligne
     */
    public function getMontantPrevuAttribute(): float
    {
        return (float) ($this->quantite_commandee * $this->prix_unitaire_prevue);
    }
    
    /**
     * Calcule le montant réel de la ligne
     */
    public function getMontantReelAttribute(): float
    {
        $quantite = $this->quantite_livree ?: 0;
        $prix = $this->prix_unitaire_reel ?: $this->prix_unitaire_prevue;
        
        return (float) ($quantite * $prix);
    }
    
    /**
     * Calcule la quantité restante à livrer
     */
    public function getQuantiteRestanteAttribute(): int
    {
        $livree = $this->quantite_livree ?: 0;
        return max(0, $this->quantite_commandee - $livree);
    }
    
    /**
     * Calcule le pourcentage de livraison
     */
    public function getPourcentageLivraisonAttribute(): float
    {
        if ($this->quantite_commandee == 0) {
            return 0.0;
        }
        
        $livree = $this->quantite_livree ?: 0;
        return (float) (($livree / $this->quantite_commandee) * 100);
    }
    
    /**
     * Vérifie si la ligne est complètement livrée
     */
    public function getEstCompletementLivreeAttribute(): bool
    {
        $livree = $this->quantite_livree ?: 0;
        return $livree >= $this->quantite_commandee;
    }
    
    /**
     * Vérifie si la ligne est partiellement livrée
     */
    public function getEstPartiellementLivreeAttribute(): bool
    {
        $livree = $this->quantite_livree ?: 0;
        return $livree > 0 && $livree < $this->quantite_commandee;
    }
    
    /**
     * Vérifie si la ligne n'est pas du tout livrée
     */
    public function getEstNonLivreeAttribute(): bool
    {
        $livree = $this->quantite_livree ?: 0;
        return $livree == 0;
    }
    
    /**
     * Différence entre le prix réel et prévu
     */
    public function getDifferencePrixAttribute(): float
    {
        if (!$this->prix_unitaire_reel) {
            return 0.0;
        }
        
        return (float) ($this->prix_unitaire_reel - $this->prix_unitaire_prevue);
    }
    
    /**
     * Pourcentage de variation du prix
     */
    public function getVariationPrixAttribute(): float
    {
        if (!$this->prix_unitaire_reel || $this->prix_unitaire_prevue == 0) {
            return 0.0;
        }
        
        return (float) ((($this->prix_unitaire_reel - $this->prix_unitaire_prevue) / $this->prix_unitaire_prevue) * 100);
    }
    
    /**
     * Marge bénéficiaire prévue
     */
    public function getMargePrevueAttribute(): float
    {
        if (!$this->produit || !$this->produit->prix_achat) {
            return 0.0;
        }
        
        return (float) ($this->prix_unitaire_prevue - $this->produit->prix_achat);
    }
    
    /**
     * Marge bénéficiaire réelle
     */
    public function getMargeReelleAttribute(): float
    {
        if (!$this->produit || !$this->produit->prix_achat || !$this->prix_unitaire_reel) {
            return 0.0;
        }
        
        return (float) ($this->prix_unitaire_reel - $this->produit->prix_achat);
    }
    
    /**
     * MUTATORS (SETTERS)
     */
    
    /**
     * S'assure que la quantité commandée est positive
     */
    public function setQuantiteCommandeeAttribute($value)
    {
        $this->attributes['quantite_commandee'] = max(0, intval($value));
    }
    
    /**
     * S'assure que la quantité livrée est positive
     */
    public function setQuantiteLivreeAttribute($value)
    {
        $this->attributes['quantite_livree'] = max(0, intval($value));
    }
    
    /**
     * Formate le prix unitaire prévu
     */
    public function setPrixUnitairePrevueAttribute($value)
    {
        $this->attributes['prix_unitaire_prevue'] = round(floatval($value), 2);
    }
    
    /**
     * Formate le prix unitaire réel
     */
    public function setPrixUnitaireReelAttribute($value)
    {
        $this->attributes['prix_unitaire_reel'] = $value ? round(floatval($value), 2) : null;
    }
    
    /**
     * MÉTHODES D'ACTION
     */
    
    /**
     * Enregistrer une livraison partielle
     */
    public function enregistrerLivraison(int $quantite, ?float $prixUnitaire = null): bool
    {
        $quantiteTotale = ($this->quantite_livree ?: 0) + $quantite;
        
        // Ne pas dépasser la quantité commandée
        if ($quantiteTotale > $this->quantite_commandee) {
            return false;
        }
        
        $this->quantite_livree = $quantiteTotale;
        
        // Si un prix est fourni, l'enregistrer
        if ($prixUnitaire !== null) {
            $this->prix_unitaire_reel = $prixUnitaire;
        }
        
        return $this->save();
    }
    
    /**
     * Marquer comme complètement livrée
     */
    public function marquerCommeLivree(?float $prixUnitaire = null): bool
    {
        $this->quantite_livree = $this->quantite_commandee;
        
        if ($prixUnitaire !== null) {
            $this->prix_unitaire_reel = $prixUnitaire;
        }
        
        return $this->save();
    }
    
    /**
     * Annuler la livraison
     */
    public function annulerLivraison(): bool
    {
        $this->quantite_livree = 0;
        $this->prix_unitaire_reel = null;
        
        return $this->save();
    }
    
    /**
     * Mettre à jour le prix unitaire réel
     */
    public function mettreAJourPrixReel(float $prix): bool
    {
        $this->prix_unitaire_reel = $prix;
        return $this->save();
    }
    
    /**
     * Vérifier si la ligne peut être modifiée
     */
    public function peutEtreModifiee(): bool
    {
        return $this->quantite_livree == 0 || $this->quantite_livree === null;
    }
    
    /**
     * Vérifier si la livraison peut être enregistrée
     */
    public function peutRecevoirLivraison(int $quantite): bool
    {
        $quantiteTotale = ($this->quantite_livree ?: 0) + $quantite;
        return $quantiteTotale <= $this->quantite_commandee;
    }
    
    /**
     * Récupérer le statut de livraison
     */
    public function getStatutLivraison(): string
    {
        if ($this->est_completement_livree) {
            return 'livree';
        } elseif ($this->est_partiellement_livree) {
            return 'partiellement_livree';
        } else {
            return 'non_livree';
        }
    }
    
    /**
     * MÉTHODES STATIQUES
     */
    
    /**
     * Récupérer le total des quantités commandées pour un produit
     */
    public static function totalQuantiteCommandeePourProduit($produitId): int
    {
        return (int) self::deProduit($produitId)
                  ->whereHas('commande', function($query) {
                      $query->whereIn('statut_commande', ['en_attente', 'confirmee']);
                  })
                  ->sum('quantite_commandee');
    }
    
    /**
     * Récupérer les lignes en attente de livraison
     */
    public static function enAttenteDeLivraison()
    {
        return self::enAttenteLivraison()
                  ->whereHas('commande', function($query) {
                      $query->whereIn('statut_commande', ['confirmee', 'livree_partiellement']);
                  })
                  ->get();
    }
    
    /**
     * Calculer le montant total prévu pour une commande
     */
    public static function montantTotalPrevuPourCommande($commandeId): float
    {
        return (float) self::deCommande($commandeId)->get()->sum(function($ligne) {
            return $ligne->montant_prevue;
        });
    }
    
    /**
     * Calculer le montant total réel pour une commande
     */
    public static function montantTotalReelPourCommande($commandeId): float
    {
        return (float) self::deCommande($commandeId)->get()->sum(function($ligne) {
            return $ligne->montant_reel;
        });
    }
}