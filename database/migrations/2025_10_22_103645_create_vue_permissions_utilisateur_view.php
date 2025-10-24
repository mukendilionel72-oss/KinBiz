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
        DB::statement("CREATE VIEW `vue_permissions_utilisateur` AS select `u`.`id` AS `utilisateur_id`,`u`.`nom` AS `nom`,`u`.`email` AS `email`,`u`.`nom_boutique` AS `nom_boutique`,`r`.`id` AS `role_id`,`r`.`nom_role` AS `nom_role`,`r`.`niveau_permission` AS `niveau_permission`,`r`.`regles_acces` AS `regles_acces`,`r`.`mots_cles` AS `mots_cles`,group_concat(distinct `r`.`nom_role` separator ',') AS `roles_assignes`,max(`r`.`niveau_permission`) AS `niveau_permission_max` from ((`kinbiz`.`utilisateurs` `u` join `kinbiz`.`utilisateur_role` `ur` on(`u`.`id` = `ur`.`utilisateur_id`)) join `kinbiz`.`roles` `r` on(`ur`.`role_id` = `r`.`id`)) group by `u`.`id`,`u`.`nom`,`u`.`email`,`u`.`nom_boutique`,`r`.`id`,`r`.`nom_role`,`r`.`niveau_permission`,`r`.`regles_acces`,`r`.`mots_cles`");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `vue_permissions_utilisateur`");
    }
};
