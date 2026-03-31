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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // Lien avec la table users (Clé étrangère)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Informations Administratives
            $table->string('matricule')->unique()->nullable();
            $table->string('departement')->nullable();
            $table->string('poste')->nullable();
            // Informations Personnelles
            $table->string('telephone')->nullable();
            $table->text('adresse')->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_embauche')->nullable();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
