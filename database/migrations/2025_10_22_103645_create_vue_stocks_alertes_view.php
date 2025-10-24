<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("CREATE VIEW `vue_stocks_alertes` AS select `p`.`id` AS `id`,`p`.`utilisateur_id` AS `utilisateur_id`,`p`.`code_produit` AS `code_produit`,`p`.`nom_produit` AS `nom_produit`,`p`.`prix_achat` AS `prix_achat`,`p`.`prix_vente` AS `prix_vente`,`p`.`quantite_stock` AS `quantite_stock`,`p`.`stock_minimal` AS `stock_minimal`,`p`.`stock_ideal` AS `stock_ideal`,`p`.`unite_mesure` AS `unite_mesure`,`p`.`imageUrls` AS `imageUrls`,`p`.`est_actif` AS `est_actif`,`p`.`mode_commande` AS `mode_commande`,`c`.`nom_categorie` AS `nom_categorie`,`d`.`code_devise` AS `code_devise`,`d`.`symbole` AS `symbole`,`f`.`nom_societe` AS `fournisseur_prefere`,case when `p`.`quantite_stock` = 0 then 'epuise' when `p`.`quantite_stock` <= `p`.`stock_minimal` then 'faible' when `p`.`quantite_stock` <= `p`.`stock_minimal` * 2 then 'moyen' else 'bon' end AS `statut_stock`,case when `p`.`quantite_stock` < `p`.`stock_minimal` then `p`.`stock_ideal` - `p`.`quantite_stock` else 0 end AS `quantite_a_commander`,case when `p`.`quantite_stock` = 0 then '#ff4444' when `p`.`quantite_stock` <= `p`.`stock_minimal` then '#ffaa00' when `p`.`quantite_stock` <= `p`.`stock_minimal` * 2 then '#ffdd00' else '#44ff44' end AS `couleur_statut`,case when `p`.`quantite_stock` = 0 then 'STOCK ÉPUISÉ - Commander urgemment' when `p`.`quantite_stock` <= `p`.`stock_minimal` then concat('ALERTE: Il reste ',`p`.`quantite_stock`,' ',`p`.`unite_mesure`,' - Commander ',`p`.`stock_ideal` - `p`.`quantite_stock`,' unités') when `p`.`quantite_stock` <= `p`.`stock_minimal` * 2 then concat('Attention: ',`p`.`quantite_stock`,' ',`p`.`unite_mesure`,' restants') else concat('Stock OK: ',`p`.`quantite_stock`,' ',`p`.`unite_mesure`) end AS `message_alerte`,`p`.`quantite_stock` * `p`.`prix_achat` AS `valeur_stock`,`p`.`prix_vente` - `p`.`prix_achat` AS `marge_unitaire`,round((`p`.`prix_vente` - `p`.`prix_achat`) / `p`.`prix_achat` * 100,2) AS `taux_marge` from (((`kinbiz`.`produits` `p` left join `kinbiz`.`categories` `c` on(`p`.`categorie_id` = `c`.`id`)) left join `kinbiz`.`devises` `d` on(`p`.`devise_id` = `d`.`id`)) left join `kinbiz`.`fournisseurs` `f` on(`p`.`fournisseur_prefere_id` = `f`.`id`)) where `p`.`est_actif` = 1");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `vue_stocks_alertes`");
    }
};
