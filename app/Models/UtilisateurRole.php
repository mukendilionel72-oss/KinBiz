<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $utilisateur_id
 * @property int $role_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Role $role
 * @property-read \App\Models\Utilisateur $utilisateur
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UtilisateurRole whereUtilisateurId($value)
 * @mixin \Eloquent
 */
class UtilisateurRole extends Model
{
    protected $table = 'utilisateur_role';
    
    protected $fillable = [
        'utilisateur_id',
        'role_id'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Relation avec le rôle
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}