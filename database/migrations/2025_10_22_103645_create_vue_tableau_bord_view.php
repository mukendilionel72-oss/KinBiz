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
        DB::statement("CREATE VIEW `vue_tableau_bord` AS select `u`.`id` AS `utilisateur_id`,`u`.`nom_boutique` AS `nom_boutique`,`u`.`imageUrl` AS `imageUrl`,(select count(0) from `kinbiz`.`ventes` `v` where `v`.`utilisateur_id` = `u`.`id` and `v`.`date_vente` = curdate()) AS `ventes_du_jour`,(select sum(`v`.`montant_total`) from `kinbiz`.`ventes` `v` where `v`.`utilisateur_id` = `u`.`id` and `v`.`date_vente` = curdate()) AS `ca_jour`,(select sum(`v`.`montant_total`) from `kinbiz`.`ventes` `v` where `v`.`utilisateur_id` = `u`.`id` and month(`v`.`date_vente`) = month(curdate())) AS `ca_mois`,(select count(0) from `kinbiz`.`vue_stocks_alertes` `vsa` where `vsa`.`utilisateur_id` = `u`.`id` and `vsa`.`statut_stock` = 'epuise') AS `produits_epuises`,(select count(0) from `kinbiz`.`vue_stocks_alertes` `vsa` where `vsa`.`utilisateur_id` = `u`.`id` and `vsa`.`statut_stock` = 'faible') AS `produits_faibles`,(select count(0) from `kinbiz`.`commandes` `c` where `c`.`utilisateur_id` = `u`.`id` and `c`.`statut_commande` = 'en_attente') AS `commandes_en_attente`,(select sum(`v`.`solde_due`) from `kinbiz`.`ventes` `v` where `v`.`utilisateur_id` = `u`.`id` and `v`.`est_vente_credit` = 1 and `v`.`solde_due` > 0) AS `total_credits`,(select sum(`d`.`montant`) from `kinbiz`.`depenses` `d` where `d`.`utilisateur_id` = `u`.`id` and month(`d`.`date_depense`) = month(curdate())) AS `depenses_mois`,(select count(0) from `kinbiz`.`ventes` `v` where `v`.`utilisateur_id` = `u`.`id` and `v`.`est_vente_credit` = 1 and `v`.`solde_due` > 0 and `v`.`date_echeance` < curdate()) AS `credits_en_retard` from `kinbiz`.`utilisateurs` `u`");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `vue_tableau_bord`");
    }
};
