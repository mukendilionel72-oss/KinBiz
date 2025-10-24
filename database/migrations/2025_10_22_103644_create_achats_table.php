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
        Schema::create('achats', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->unsignedBigInteger('fournisseur_id')->index('fournisseur_id');
            $table->unsignedBigInteger('commande_id')->nullable()->index('commande_id');
            $table->string('numero_achat', 100)->unique('numero_achat');
            $table->date('date_achat')->index('idx_achats_date');
            $table->enum('mode_paiement', ['especes', 'credit', 'cheque', 'virement'])->nullable()->default('especes');
            $table->enum('statut_achat', ['paye', 'en_attente', 'partiel'])->nullable()->default('en_attente');
            $table->decimal('montant_total', 15);
            $table->decimal('montant_paye', 15)->nullable()->default(0);
            $table->decimal('solde_due', 15)->nullable()->default(0);
            $table->unsignedBigInteger('devise_id')->default(1)->index('devise_id');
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
        Schema::dropIfExists('achats');
    }
};
