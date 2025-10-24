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
        Schema::table('ventes', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'ventes_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['vendeur_id'], 'ventes_ibfk_2')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['devise_id'], 'ventes_ibfk_3')->references(['id'])->on('devises')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign('ventes_ibfk_1');
            $table->dropForeign('ventes_ibfk_2');
            $table->dropForeign('ventes_ibfk_3');
        });
    }
};
