<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int $categorie_id
 * @property string $code_produit
 * @property string $nom_produit
 * @property string|null $description
 * @property string $prix_achat
 * @property string $prix_vente
 * @property int|null $quantite_stock
 * @property int|null $stock_minimal
 * @property string|null $unite_mesure
 * @property string|null $imageUrls
 * @property int $devise_id
 * @property int|null $est_actif
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LignesVente> $lignesVentes
 * @property-read int|null $lignes_ventes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MouvementsStock> $mouvementsStocks
 * @property-read int|null $mouvements_stocks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereCategorieId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereCodeProduit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereEstActif($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereImageUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereNomProduit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit wherePrixAchat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit wherePrixVente($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereQuantiteStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereStockMinimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereUniteMesure($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereUtilisateurId($value)
 * @property int|null $stock_ideal
 * @property int|null $fournisseur_prefere_id
 * @property string|null $mode_commande
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereFournisseurPrefereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereModeCommande($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produit whereStockIdeal($value)
 * @mixin \Eloquent
 */
class Produit extends Model
{
    protected $table = 'produits';
    
    protected $fillable = [
        'utilisateur_id',
        'categorie_id',
        'code_produit',
        'nom_produit',
        'description',
        'prix_achat',
        'prix_vente',
        'quantite_stock',
        'stock_minimal',
        'unite_mesure',
        'imageUrls',
        'devise_id',
        'est_actif'
    ];
    public function lignesVentes()
    {
        return $this->hasMany(LignesVente::class, 'produit_id');
    }
    public function mouvementsStocks()
    {
        return $this->hasMany(MouvementsStock::class, 'produit_id');
    }
}