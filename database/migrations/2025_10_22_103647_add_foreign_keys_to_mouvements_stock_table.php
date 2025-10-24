<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'mouvements_stock_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['produit_id'], 'mouvements_stock_ibfk_2')->references(['id'])->on('produits')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['fournisseur_id'], 'mouvements_stock_ibfk_3')->references(['id'])->on('fournisseurs')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['commande_id'], 'mouvements_stock_ibfk_4')->references(['id'])->on('commandes')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['devise_id'], 'mouvements_stock_ibfk_5')->references(['id'])->on('devises')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->dropForeign('mouvements_stock_ibfk_1');
            $table->dropForeign('mouvements_stock_ibfk_2');
            $table->dropForeign('mouvements_stock_ibfk_3');
            $table->dropForeign('mouvements_stock_ibfk_4');
            $table->dropForeign('mouvements_stock_ibfk_5');
        });
    }
};
