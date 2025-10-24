<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int $fournisseur_id
 * @property string $numero_achat
 * @property string $date_achat
 * @property string|null $mode_paiement
 * @property string|null $statut_achat
 * @property string $montant_total
 * @property string|null $montant_paye
 * @property string|null $solde_due
 * @property int $devise_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereDateAchat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereFournisseurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereModePaiement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereMontantPaye($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereMontantTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereNumeroAchat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereSoldeDue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereStatutAchat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereUtilisateurId($value)
 * @property int|null $commande_id
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Achat whereCommandeId($value)
 * @mixin \Eloquent
 */
class Achat extends Model
{
    protected $table = 'achats';
    
    protected $fillable = [
        'utilisateur_id',
        'fournisseur_id',
        'numero_achat',
        'date_achat',
        'mode_paiement',
        'statut_achat',
        'montant_total',
        'montant_paye',
        'solde_due',
        'devise_id',
        'notes'
    ];
}