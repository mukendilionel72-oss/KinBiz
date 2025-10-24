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
        Schema::table('produits', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'produits_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['categorie_id'], 'produits_ibfk_2')->references(['id'])->on('categories')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['devise_id'], 'produits_ibfk_3')->references(['id'])->on('devises')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['fournisseur_prefere_id'], 'produits_ibfk_4')->references(['id'])->on('fournisseurs')->onUpdate('restrict')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropForeign('produits_ibfk_1');
            $table->dropForeign('produits_ibfk_2');
            $table->dropForeign('produits_ibfk_3');
            $table->dropForeign('produits_ibfk_4');
        });
    }
};
