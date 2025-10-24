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
        Schema::create('sessions_inventaire', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id');
            $table->date('date_inventaire')->default('CURRENT_DATE');
            $table->enum('statut', ['en_cours', 'termine', 'annule'])->nullable()->default('en_cours');
            $table->integer('produits_total')->nullable()->default(0);
            $table->integer('produits_verifies')->nullable()->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->index(['utilisateur_id', 'statut'], 'idx_sessions_inventaire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions_inventaire');
    }
};
