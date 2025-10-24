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
        Schema::table('sessions_inventaire', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'sessions_inventaire_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sessions_inventaire', function (Blueprint $table) {
            $table->dropForeign('sessions_inventaire_ibfk_1');
        });
    }
};
