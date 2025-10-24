<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property string $code_produit
 * @property string $nom_produit
 * @property string $prix_achat
 * @property string $prix_vente
 * @property int|null $quantite_stock
 * @property int|null $stock_minimal
 * @property string|null $unite_mesure
 * @property string|null $imageUrls
 * @property int|null $est_actif
 * @property string $nom_categorie
 * @property string $code_devise
 * @property string $symbole
 * @property string|null $statut_stock
 * @property string|null $couleur_statut
 * @property string|null $message_alerte
 * @property string|null $valeur_stock
 * @property string $marge_unitaire
 * @property string|null $pourcentage_marge
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereCodeDevise($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereCodeProduit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereCouleurStatut($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereEstActif($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereImageUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereMargeUnitaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereMessageAlerte($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereNomCategorie($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereNomProduit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte wherePourcentageMarge($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte wherePrixAchat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte wherePrixVente($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereQuantiteStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereStatutStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereStockMinimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereSymbole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereUniteMesure($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereUtilisateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereValeurStock($value)
 * @property int|null $stock_ideal
 * @property string|null $mode_commande
 * @property string|null $fournisseur_prefere
 * @property int|null $quantite_a_commander
 * @property string|null $taux_marge
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereFournisseurPrefere($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereModeCommande($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereQuantiteACommander($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereStockIdeal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueStocksAlerte whereTauxMarge($value)
 * @mixin \Eloquent
 */
class VueStocksAlerte extends Model
{
    protected $table = 'vue_stocks_alertes';
    
    protected $fillable = [
        'utilisateur_id',
        'code_produit',
        'nom_produit',
        'prix_achat',
        'prix_vente',
        'quantite_stock',
        'stock_minimal',
        'unite_mesure',
        'imageUrls',
        'est_actif',
        'nom_categorie',
        'code_devise',
        'symbole',
        'statut_stock',
        'couleur_statut',
        'message_alerte',
        'valeur_stock',
        'marge_unitaire',
        'pourcentage_marge'
    ];
}