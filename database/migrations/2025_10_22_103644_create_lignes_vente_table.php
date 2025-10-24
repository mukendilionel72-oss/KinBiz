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
        Schema::create('lignes_vente', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vente_id')->index('vente_id');
            $table->unsignedBigInteger('produit_id')->index('idx_lignes_vente_produit');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 15);
            $table->decimal('prix_achat_unitaire', 15);
            $table->decimal('prix_total', 15);
            $table->decimal('marge_beneficiaire', 15);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_vente');
    }
};
