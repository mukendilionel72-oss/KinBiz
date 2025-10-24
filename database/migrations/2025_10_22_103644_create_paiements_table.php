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
        Schema::create('paiements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->unsignedBigInteger('vente_id')->index('vente_id');
            $table->decimal('montant_paye', 15);
            $table->enum('mode_paiement', ['especes', 'cheque', 'virement', 'mobile', 'carte']);
            $table->date('date_paiement')->index('idx_paiements_date');
            $table->string('reference_paiement')->nullable();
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
        Schema::dropIfExists('paiements');
    }
};
