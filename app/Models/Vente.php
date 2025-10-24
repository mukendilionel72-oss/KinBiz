<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int|null $vendeur_id
 * @property string|null $nom_client
 * @property string|null $telephone_client
 * @property string|null $email_client
 * @property string|null $adresse_client
 * @property string $numero_facture
 * @property string $date_vente
 * @property string|null $mode_paiement
 * @property string|null $statut_vente
 * @property string $sous_total
 * @property string|null $montant_taxe
 * @property string|null $montant_remise
 * @property string $montant_total
 * @property string|null $montant_paye
 * @property string|null $solde_due
 * @property int $devise_id
 * @property int|null $est_vente_credit
 * @property string|null $date_echeance
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LignesVente> $lignesVentes
 * @property-read int|null $lignes_ventes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Paiement> $paiements
 * @property-read int|null $paiements_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereAdresseClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereDateEcheance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereDateVente($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereEmailClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereEstVenteCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereModePaiement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereMontantPaye($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereMontantRemise($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereMontantTaxe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereMontantTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereNomClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereNumeroFacture($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereSoldeDue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereSousTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereStatutVente($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereTelephoneClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereUtilisateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vente whereVendeurId($value)
 * @mixin \Eloquent
 */
class Vente extends Model
{
    protected $table = 'ventes';
    
    protected $fillable = [
        'utilisateur_id',
        'vendeur_id',
        'nom_client',
        'telephone_client',
        'email_client',
        'adresse_client',
        'numero_facture',
        'date_vente',
        'mode_paiement',
        'statut_vente',
        'sous_total',
        'montant_taxe',
        'montant_remise',
        'montant_total',
        'montant_paye',
        'solde_due',
        'devise_id',
        'est_vente_credit',
        'date_echeance',
        'notes'
    ];
    public function lignesVentes()
    {
        return $this->hasMany(LignesVente::class, 'vente_id');
    }
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'vente_id');
    }
}