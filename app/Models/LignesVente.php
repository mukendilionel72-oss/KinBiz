<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $vente_id
 * @property int $produit_id
 * @property int $quantite
 * @property string $prix_unitaire
 * @property string $prix_achat_unitaire
 * @property string $prix_total
 * @property string $marge_beneficiaire
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereMargeBeneficiaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente wherePrixAchatUnitaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente wherePrixTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente wherePrixUnitaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereProduitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereQuantite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LignesVente whereVenteId($value)
 * @mixin \Eloquent
 */
class LignesVente extends Model
{
    protected $table = 'lignes_vente';
    
    protected $fillable = [
        'vente_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'prix_achat_unitaire',
        'prix_total',
        'marge_beneficiaire'
    ];
}