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
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_fiche')->unique();
            $table->date('date');
            //$table->enum('type_probleme', ['matériel', 'logiciel', 'réseau', 'plusieurs', 'autre']);
            $table->json('type_probleme');
            //$table->set('type_probleme', ['logiciel', 'materiel', 'réseau', 'autres']);
            $table->text('description_probleme');
            $table->text('actions_realisees')->nullable();
            $table->boolean('probleme_resolu')->default(false);
            $table->text('commentaire')->nullable();
            $table->foreignId('user_id')->constrained(); // Intervenant
            $table->text('autres_intervenants')->nullable();
            $table->foreignId('demandeur_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
