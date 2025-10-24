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
        Schema::create('commandes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->unsignedBigInteger('fournisseur_id')->index('fournisseur_id');
            $table->string('numero_commande', 100)->unique('numero_commande');
            $table->date('date_commande')->index('idx_commandes_date');
            $table->date('date_livraison_prevue')->nullable();
            $table->enum('statut_commande', ['en_attente', 'confirmee', 'livree_partiellement', 'livree', 'annulee'])->nullable()->default('en_attente')->index('idx_commandes_statut');
            $table->enum('mode_creation', ['auto', 'manuel', 'hybride'])->nullable()->default('manuel');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
