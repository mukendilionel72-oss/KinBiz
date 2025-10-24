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
        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'fournisseurs_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['devise_id'], 'fournisseurs_ibfk_2')->references(['id'])->on('devises')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            $table->dropForeign('fournisseurs_ibfk_1');
            $table->dropForeign('fournisseurs_ibfk_2');
        });
    }
};
