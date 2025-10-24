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
        Schema::create('ventes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->unsignedBigInteger('vendeur_id')->nullable()->index('vendeur_id');
            $table->string('nom_client')->nullable();
            $table->string('telephone_client', 50)->nullable();
            $table->string('email_client')->nullable();
            $table->text('adresse_client')->nullable();
            $table->string('numero_facture', 100)->unique('numero_facture');
            $table->date('date_vente')->index('idx_ventes_date');
            $table->enum('mode_paiement', ['especes', 'credit', 'mobile', 'carte'])->nullable()->default('especes');
            $table->enum('statut_vente', ['terminee', 'en_attente', 'annulee'])->nullable()->default('terminee');
            $table->decimal('sous_total', 15);
            $table->decimal('montant_taxe', 15)->nullable()->default(0);
            $table->decimal('montant_remise', 15)->nullable()->default(0);
            $table->decimal('montant_total', 15);
            $table->decimal('montant_paye', 15)->nullable()->default(0);
            $table->decimal('solde_due', 15)->nullable()->default(0);
            $table->unsignedBigInteger('devise_id')->default(1)->index('devise_id');
            $table->boolean('est_vente_credit')->nullable()->default(false);
            $table->date('date_echeance')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->index(['nom_client', 'telephone_client'], 'idx_ventes_client');
            $table->index(['est_vente_credit', 'date_echeance'], 'idx_ventes_credit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
