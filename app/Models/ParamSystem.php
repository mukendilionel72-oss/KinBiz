<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nom_plateforme
 * @property string|null $slogan
 * @property string|null $description_plateforme
 * @property string|null $version
 * @property string|null $email_contact
 * @property string|null $telephone_contact
 * @property string|null $adresse_physique
 * @property string|null $site_web
 * @property string|null $devise_par_defaut
 * @property string|null $fuseau_horaire
 * @property string|null $format_date
 * @property string|null $langue_par_defaut
 * @property string|null $taux_tva
 * @property int|null $seuil_alerte_stock
 * @property string|null $marge_beneficiaire_min
 * @property int|null $notifier_stock_faible
 * @property int|null $notifier_stock_epuise
 * @property int|null $notifier_ventes_journalieres
 * @property string|null $logo_plateforme
 * @property string|null $favicon_plateforme
 * @property string|null $couleur_principale
 * @property string|null $couleur_secondaire
 * @property int|null $duree_session
 * @property int|null $tentatives_connexion
 * @property int|null $maintenance_mode
 * @property string|null $message_maintenance
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereAdressePhysique($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereCouleurPrincipale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereCouleurSecondaire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereDescriptionPlateforme($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereDeviseParDefaut($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereDureeSession($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereEmailContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereFaviconPlateforme($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereFormatDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereFuseauHoraire($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereLangueParDefaut($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereLogoPlateforme($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereMaintenanceMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereMargeBeneficiaireMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereMessageMaintenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereNomPlateforme($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereNotifierStockEpuise($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereNotifierStockFaible($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereNotifierVentesJournalieres($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereSeuilAlerteStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereSiteWeb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereSlogan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereTauxTva($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereTelephoneContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereTentativesConnexion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParamSystem whereVersion($value)
 * @mixin \Eloquent
 */
class ParamSystem extends Model
{
    protected $table = 'param_system';
    
    protected $fillable = [
        'nom_plateforme',
        'slogan',
        'description_plateforme',
        'version',
        'email_contact',
        'telephone_contact',
        'adresse_physique',
        'site_web',
        'devise_par_defaut',
        'fuseau_horaire',
        'format_date',
        'langue_par_defaut',
        'taux_tva',
        'seuil_alerte_stock',
        'marge_beneficiaire_min',
        'notifier_stock_faible',
        'notifier_stock_epuise',
        'notifier_ventes_journalieres',
        'logo_plateforme',
        'favicon_plateforme',
        'couleur_principale',
        'couleur_secondaire',
        'duree_session',
        'tentatives_connexion',
        'maintenance_mode',
        'message_maintenance'
    ];
}