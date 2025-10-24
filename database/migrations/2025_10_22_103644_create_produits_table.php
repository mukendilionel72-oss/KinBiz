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
        Schema::create('produits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('idx_produits_utilisateur');
            $table->unsignedBigInteger('categorie_id')->index('categorie_id');
            $table->string('code_produit', 50)->unique('code_produit');
            $table->string('nom_produit');
            $table->text('description')->nullable();
            $table->decimal('prix_achat', 15);
            $table->decimal('prix_vente', 15);
            $table->integer('quantite_stock')->nullable()->default(0);
            $table->integer('stock_minimal')->nullable()->default(5);
            $table->integer('stock_ideal')->nullable()->default(15);
            $table->string('unite_mesure', 50)->nullable();
            $table->json('imageUrls')->nullable();
            $table->unsignedBigInteger('devise_id')->default(1)->index('devise_id');
            $table->unsignedBigInteger('fournisseur_prefere_id')->nullable()->index('idx_produits_fournisseur');
            $table->enum('mode_commande', ['auto', 'manuel', 'hybride'])->nullable()->default('hybride')->index('idx_produits_mode_commande');
            $table->boolean('est_actif')->nullable()->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->index(['quantite_stock', 'stock_minimal'], 'idx_stocks_alertes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
