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
        Schema::table('lignes_vente', function (Blueprint $table) {
            $table->foreign(['vente_id'], 'lignes_vente_ibfk_1')->references(['id'])->on('ventes')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['produit_id'], 'lignes_vente_ibfk_2')->references(['id'])->on('produits')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lignes_vente', function (Blueprint $table) {
            $table->dropForeign('lignes_vente_ibfk_1');
            $table->dropForeign('lignes_vente_ibfk_2');
        });
    }
};
