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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom');
            $table->string('email')->unique('email');
            $table->string('mot_de_passe');
            $table->string('nom_boutique')->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('indicatif', 5)->nullable()->default('+243');
            $table->text('adresse')->nullable();
            $table->longText('imageUrl')->nullable();
            $table->string('poste')->default('Employé');
            $table->string('departement')->default('Général')->index('idx_utilisateurs_departement');
            $table->date('date_embauche')->default('CURRENT_DATE')->index('idx_utilisateurs_date_embauche');
            $table->enum('type_contrat', ['CDI', 'CDD', 'INTERIM', 'STAGE'])->nullable()->default('CDI');
            $table->enum('statut', ['ACTIF', 'INACTIF', 'CONGE'])->nullable()->default('ACTIF')->index('idx_utilisateurs_statut');
            $table->rememberToken();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
