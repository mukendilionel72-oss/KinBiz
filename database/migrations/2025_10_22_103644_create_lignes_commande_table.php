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
        Schema::create('lignes_commande', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('commande_id')->index('commande_id');
            $table->unsignedBigInteger('produit_id')->index('idx_lignes_commande_produit');
            $table->integer('quantite_commandee');
            $table->decimal('prix_unitaire_prevue', 15);
            $table->integer('quantite_livree')->nullable()->default(0);
            $table->decimal('prix_unitaire_reel', 15)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_commande');
    }
};
