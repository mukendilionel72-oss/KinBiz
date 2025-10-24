<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int $vente_id
 * @property string $montant_paye
 * @property string $mode_paiement
 * @property string $date_paiement
 * @property string|null $reference_paiement
 * @property int $devise_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereDatePaiement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereModePaiement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereMontantPaye($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereReferencePaiement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereUtilisateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Paiement whereVenteId($value)
 * @mixin \Eloquent
 */
class Paiement extends Model
{
    protected $table = 'paiements';
    
    protected $fillable = [
        'utilisateur_id',
        'vente_id',
        'montant_paye',
        'mode_paiement',
        'date_paiement',
        'reference_paiement',
        'devise_id',
        'notes'
    ];
}