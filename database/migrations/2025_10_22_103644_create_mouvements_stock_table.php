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
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->unsignedBigInteger('produit_id')->index('produit_id');
            $table->unsignedBigInteger('fournisseur_id')->nullable()->index('fournisseur_id');
            $table->unsignedBigInteger('commande_id')->nullable()->index('commande_id');
            $table->enum('type_mouvement', ['entree', 'sortie']);
            $table->integer('quantite');
            $table->decimal('cout_unitaire', 15)->nullable();
            $table->decimal('cout_total', 15)->nullable();
            $table->unsignedBigInteger('devise_id')->default(1)->index('devise_id');
            $table->text('raison');
            $table->date('date_mouvement')->index('idx_mouvements_date');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
