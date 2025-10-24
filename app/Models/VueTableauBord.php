<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $utilisateur_id
 * @property string|null $nom_boutique
 * @property string|null $imageUrl
 * @property int|null $ventes_du_jour
 * @property string|null $ca_jour
 * @property string|null $ca_mois
 * @property int|null $produits_epuises
 * @property int|null $produits_faibles
 * @property string|null $total_credits
 * @property string|null $depenses_mois
 * @property int|null $credits_en_retard
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereCaJour($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereCaMois($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereCreditsEnRetard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereDepensesMois($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereNomBoutique($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereProduitsEpuises($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereProduitsFaibles($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereTotalCredits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereUtilisateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereVentesDuJour($value)
 * @property int|null $commandes_en_attente
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VueTableauBord whereCommandesEnAttente($value)
 * @mixin \Eloquent
 */
class VueTableauBord extends Model
{
    protected $table = 'vue_tableau_bord';
    
    protected $fillable = [
        'utilisateur_id',
        'nom_boutique',
        'imageUrl',
        'ventes_du_jour',
        'ca_jour',
        'ca_mois',
        'produits_epuises',
        'produits_faibles',
        'total_credits',
        'depenses_mois',
        'credits_en_retard'
    ];
}