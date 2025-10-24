<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int $produit_id
 * @property int|null $fournisseur_id
 * @property string $type_mouvement
 * @property int $quantite
 * @property string|null $cout_unitaire
 * @property string|null $cout_total
 * @property int $devise_id
 * @property string $raison
 * @property string $date_mouvement
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereCoutTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereCoutUnitaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereDateMouvement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereFournisseurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereProduitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereQuantite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereRaison($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereTypeMouvement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereUtilisateurId($value)
 * @property int|null $commande_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MouvementsStock whereCommandeId($value)
 * @mixin \Eloquent
 */
class MouvementsStock extends Model
{
    protected $table = 'mouvements_stock';
    
    protected $fillable = [
        'utilisateur_id',
        'produit_id',
        'fournisseur_id',
        'type_mouvement',
        'quantite',
        'cout_unitaire',
        'cout_total',
        'devise_id',
        'raison',
        'date_mouvement'
    ];
}