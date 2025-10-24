<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $code_devise
 * @property string $nom_devise
 * @property string $symbole
 * @property string|null $taux_change
 * @property int|null $est_devise_base
 * @property int|null $est_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Achat> $achats
 * @property-read int|null $achats_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Depense> $depenses
 * @property-read int|null $depenses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Fournisseur> $fournisseurs
 * @property-read int|null $fournisseurs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MouvementsStock> $mouvementsStocks
 * @property-read int|null $mouvements_stocks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Paiement> $paiements
 * @property-read int|null $paiements_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Produit> $produits
 * @property-read int|null $produits_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Utilisateur> $utilisateurs
 * @property-read int|null $utilisateurs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Vente> $ventes
 * @property-read int|null $ventes_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereCodeDevise($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereEstActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereEstDeviseBase($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereNomDevise($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereSymbole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereTauxChange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Devise whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Devise extends Model
{
    protected $table = 'devises';
    
    protected $fillable = [
        'code_devise',
        'nom_devise',
        'symbole',
        'taux_change',
        'est_devise_base',
        'est_active'
    ];
    public function achats()
    {
        return $this->hasMany(Achat::class, 'devise_id');
    }
    public function depenses()
    {
        return $this->hasMany(Depense::class, 'devise_id');
    }
    public function fournisseurs()
    {
        return $this->hasMany(Fournisseur::class, 'devise_id');
    }
    public function mouvementsStocks()
    {
        return $this->hasMany(MouvementsStock::class, 'devise_id');
    }
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'devise_id');
    }
    public function produits()
    {
        return $this->hasMany(Produit::class, 'devise_id');
    }
    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'devise_id');
    }
    public function ventes()
    {
        return $this->hasMany(Vente::class, 'devise_id');
    }
}