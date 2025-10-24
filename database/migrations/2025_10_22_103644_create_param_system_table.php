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
        Schema::create('param_system', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom_plateforme')->default('KinBiz');
            $table->string('slogan', 500)->nullable();
            $table->text('description_plateforme')->nullable();
            $table->string('version', 50)->nullable()->default('1.0.0');
            $table->string('email_contact')->nullable();
            $table->string('telephone_contact', 50)->nullable();
            $table->text('adresse_physique')->nullable();
            $table->string('site_web')->nullable();
            $table->string('devise_par_defaut', 10)->nullable()->default('USD');
            $table->string('fuseau_horaire', 50)->nullable()->default('Africa/Kinshasa');
            $table->string('format_date', 50)->nullable()->default('d/m/Y');
            $table->string('langue_par_defaut', 10)->nullable()->default('fr');
            $table->decimal('taux_tva', 5)->nullable()->default(0);
            $table->integer('seuil_alerte_stock')->nullable()->default(5);
            $table->decimal('marge_beneficiaire_min', 5)->nullable()->default(20);
            $table->boolean('notifier_stock_faible')->nullable()->default(true);
            $table->boolean('notifier_stock_epuise')->nullable()->default(true);
            $table->boolean('notifier_ventes_journalieres')->nullable()->default(true);
            $table->longText('logo_plateforme')->nullable();
            $table->longText('favicon_plateforme')->nullable();
            $table->string('couleur_principale', 7)->nullable()->default('#3498db');
            $table->string('couleur_secondaire', 7)->nullable()->default('#2ecc71');
            $table->integer('duree_session')->nullable()->default(120);
            $table->integer('tentatives_connexion')->nullable()->default(3);
            $table->boolean('maintenance_mode')->nullable()->default(false)->index('idx_param_system_actif');
            $table->text('message_maintenance')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('param_system');
    }
};
