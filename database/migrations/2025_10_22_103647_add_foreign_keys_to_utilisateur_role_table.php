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
        Schema::table('utilisateur_role', function (Blueprint $table) {
            $table->foreign(['utilisateur_id'], 'utilisateur_role_ibfk_1')->references(['id'])->on('utilisateurs')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['role_id'], 'utilisateur_role_ibfk_2')->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('utilisateur_role', function (Blueprint $table) {
            $table->dropForeign('utilisateur_role_ibfk_1');
            $table->dropForeign('utilisateur_role_ibfk_2');
        });
    }
};
