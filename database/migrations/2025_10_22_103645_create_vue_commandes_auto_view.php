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
        DB::statement("CREATE VIEW `vue_commandes_auto` AS select `p`.`utilisateur_id` AS `utilisateur_id`,`p`.`id` AS `produit_id`,`p`.`code_produit` AS `code_produit`,`p`.`nom_produit` AS `nom_produit`,`p`.`quantite_stock` AS `quantite_stock`,`p`.`stock_minimal` AS `stock_minimal`,`p`.`stock_ideal` AS `stock_ideal`,`p`.`fournisseur_prefere_id` AS `fournisseur_prefere_id`,`f`.`nom_societe` AS `fournisseur`,`f`.`personne_contact` AS `personne_contact`,`f`.`telephone` AS `tel_fournisseur`,`p`.`stock_ideal` - `p`.`quantite_stock` AS `quantite_a_commander`,`p`.`prix_achat` AS `prix_estime`,`p`.`prix_achat` * (`p`.`stock_ideal` - `p`.`quantite_stock`) AS `montant_estime`,`p`.`mode_commande` AS `mode_commande`,'auto' AS `type_suggestion` from (`kinbiz`.`produits` `p` left join `kinbiz`.`fournisseurs` `f` on(`p`.`fournisseur_prefere_id` = `f`.`id`)) where `p`.`est_actif` = 1 and `p`.`quantite_stock` < `p`.`stock_minimal` and `p`.`mode_commande` in ('auto','hybride') and `p`.`stock_ideal` - `p`.`quantite_stock` > 0");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `vue_commandes_auto`");
    }
};
