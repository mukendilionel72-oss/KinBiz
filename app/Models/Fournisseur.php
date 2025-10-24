<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property string $code_fournisseur
 * @property string $nom_societe
 * @property string|null $personne_contact
 * @property string|null $telephone
 * @property string|null $email
 * @property string|null $adresse
 * @property string|null $imageUrl
 * @property int $devise_id
 * @property string|null $solde_credit
 * @property int|null $est_actif
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Achat> $achats
 * @property-read int|null $achats_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MouvementsStock> $mouvementsStocks
 * @property-read int|null $mouvements_stocks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereAdresse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereCodeFournisseur($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereEstActif($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereNomSociete($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur wherePersonneContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereSoldeCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fournisseur whereUtilisateurId($value)
 * @mixin \Eloquent
 */
class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    
    protected $fillable = [
        'utilisateur_id',
        'code_fournisseur',
        'nom_societe',
        'personne_contact',
        'telephone',
        'email',
        'adresse',
        'imageUrl',
        'devise_id',
        'solde_credit',
        'est_actif'
    ];
    public function achats()
    {
        return $this->hasMany(Achat::class, 'fournisseur_id');
    }
    public function mouvementsStocks()
    {
        return $this->hasMany(MouvementsStock::class, 'fournisseur_id');
    }
}