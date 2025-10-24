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
        Schema::create('devises', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code_devise', 3)->unique('code_devise');
            $table->string('nom_devise', 100);
            $table->string('symbole', 10);
            $table->decimal('taux_change', 15, 6)->nullable()->default(1);
            $table->boolean('est_devise_base')->nullable()->default(false);
            $table->boolean('est_active')->nullable()->default(true);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devises');
    }
};
