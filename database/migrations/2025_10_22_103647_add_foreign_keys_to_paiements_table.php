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
        Schema::table('paiements', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'paiements_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['vente_id'], 'paiements_ibfk_2')->references(['id'])->on('ventes')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['devise_id'], 'paiements_ibfk_3')->references(['id'])->on('devises')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropForeign('paiements_ibfk_1');
            $table->dropForeign('paiements_ibfk_2');
            $table->dropForeign('paiements_ibfk_3');
        });
    }
};
