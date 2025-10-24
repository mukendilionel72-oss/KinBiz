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
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('utilisateur_id')->index('utilisateur_id');
            $table->string('code_fournisseur', 50)->unique('code_fournisseur');
            $table->string('nom_societe');
            $table->string('personne_contact')->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('email')->nullable();
            $table->text('adresse')->nullable();
            $table->longText('imageUrl')->nullable();
            $table->unsignedBigInteger('devise_id')->default(1)->index('devise_id');
            $table->decimal('solde_credit', 15)->nullable()->default(0);
            $table->boolean('est_actif')->nullable()->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
