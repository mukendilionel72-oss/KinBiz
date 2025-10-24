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
        DB::unprepared("CREATE DEFINER=`root`@`localhost` PROCEDURE `traiter_livraison_commande`(
    IN p_commande_id BIGINT UNSIGNED,
    IN p_utilisateur_id BIGINT UNSIGNED
)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_produit_id BIGINT UNSIGNED;
    DECLARE v_quantite_commandee INTEGER;
    DECLARE v_quantite_livree INTEGER;
    DECLARE v_prix_unitaire DECIMAL(15,2);
    DECLARE v_fournisseur_id BIGINT UNSIGNED;
    
    -- Curseur pour les lignes de commande
    DECLARE cur_lignes CURSOR FOR 
    SELECT produit_id, quantite_commandee, quantite_livree, prix_unitaire_prevue
    FROM lignes_commande 
    WHERE commande_id = p_commande_id;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Récupérer le fournisseur
    SELECT fournisseur_id INTO v_fournisseur_id FROM commandes WHERE id = p_commande_id;
    
    OPEN cur_lignes;
    
    read_loop: LOOP
        FETCH cur_lignes INTO v_produit_id, v_quantite_commandee, v_quantite_livree, v_prix_unitaire;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Si la quantité livrée est inférieure à la quantité commandée, créer un mouvement d'entrée
        IF v_quantite_livree > 0 THEN
            INSERT INTO mouvements_stock (
                utilisateur_id, produit_id, fournisseur_id, commande_id,
                type_mouvement, quantite, cout_unitaire, cout_total,
                raison, date_mouvement
            ) VALUES (
                p_utilisateur_id, v_produit_id, v_fournisseur_id, p_commande_id,
                'entree', v_quantite_livree, v_prix_unitaire, (v_quantite_livree * v_prix_unitaire),
                'Livraison commande', CURDATE()
            );
        END IF;
        
    END LOOP;
    
    CLOSE cur_lignes;
    
    -- Marquer la commande comme livrée
    UPDATE commandes 
    SET statut_commande = 'livree',
        updated_at = CURRENT_TIMESTAMP
    WHERE id = p_commande_id;
    
END");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS traiter_livraison_commande");
    }
};
