<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property string $categorie_depense
 * @property string $description
 * @property string $montant
 * @property int $devise_id
 * @property string $date_depense
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereCategorieDepense($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereDateDepense($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereDeviseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereMontant($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Depense whereUtilisateurId($value)
 * @mixin \Eloquent
 */
class Depense extends Model
{
    protected $table = 'depenses';
    
    protected $fillable = [
        'utilisateur_id',
        'categorie_depense',
        'description',
        'montant',
        'devise_id',
        'date_depense',
        'notes'
    ];
}