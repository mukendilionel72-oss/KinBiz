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
        DB::unprepared("CREATE DEFINER=`root`@`localhost` PROCEDURE `generer_commandes_auto`(IN p_utilisateur_id BIGINT UNSIGNED)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_produit_id BIGINT UNSIGNED;
    DECLARE v_fournisseur_id BIGINT UNSIGNED;
    DECLARE v_quantite INTEGER;
    DECLARE v_prix_achat DECIMAL(15,2);
    DECLARE v_nom_produit VARCHAR(255);
    DECLARE v_nom_fournisseur VARCHAR(255);
    DECLARE v_numero_commande VARCHAR(100);
    DECLARE v_commande_id BIGINT UNSIGNED;
    
    -- Curseur pour les produits nécessitant une commande auto
    DECLARE cur_auto CURSOR FOR 
    SELECT 
        p.id, 
        p.fournisseur_prefere_id,
        (p.stock_ideal - p.quantite_stock) as quantite,
        p.prix_achat,
        p.nom_produit,
        f.nom_societe
    FROM produits p
    LEFT JOIN fournisseurs f ON p.fournisseur_prefere_id = f.id
    WHERE p.utilisateur_id = p_utilisateur_id
    AND p.est_actif = TRUE
    AND p.mode_commande = 'auto'
    AND p.quantite_stock < p.stock_minimal
    AND (p.stock_ideal - p.quantite_stock) > 0;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur_auto;
    
    read_loop: LOOP
        FETCH cur_auto INTO v_produit_id, v_fournisseur_id, v_quantite, v_prix_achat, v_nom_produit, v_nom_fournisseur;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Générer un numéro de commande unique
        SET v_numero_commande = CONCAT('CMD-AUTO-', DATE_FORMAT(NOW(), '%Y%m%d-'), LPAD(FLOOR(RAND() * 10000), 4, '0'));
        
        -- Créer la commande
        INSERT INTO commandes (
            utilisateur_id, fournisseur_id, numero_commande, 
            date_commande, date_livraison_prevue, statut_commande, mode_creation, notes
        ) VALUES (
            p_utilisateur_id, v_fournisseur_id, v_numero_commande,
            CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'en_attente', 'auto',
            CONCAT('Commande auto générée pour ', v_nom_produit)
        );
        
        SET v_commande_id = LAST_INSERT_ID();
        
        -- Ajouter la ligne de commande
        INSERT INTO lignes_commande (
            commande_id, produit_id, quantite_commandee, prix_unitaire_prevue
        ) VALUES (
            v_commande_id, v_produit_id, v_quantite, v_prix_achat
        );
        
    END LOOP;
    
    CLOSE cur_auto;
END");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS generer_commandes_auto");
    }
};
