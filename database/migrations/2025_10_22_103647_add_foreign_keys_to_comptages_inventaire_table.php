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
        Schema::table('comptages_inventaire', function (Blueprint $table) {
            $table->foreign(['session_id'], 'comptages_inventaire_ibfk_1')->references(['id'])->on('sessions_inventaire')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['produit_id'], 'comptages_inventaire_ibfk_2')->references(['id'])->on('produits')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comptages_inventaire', function (Blueprint $table) {
            $table->dropForeign('comptages_inventaire_ibfk_1');
            $table->dropForeign('comptages_inventaire_ibfk_2');
        });
    }
};
