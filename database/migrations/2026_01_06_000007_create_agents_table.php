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
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('matricule')->unique();
            $table->string('prenom');
            $table->string('nom');
            $table->string('telephone')->nullable();
            $table->string('telephone_urgence')->nullable();

            // Affectation
            $table->foreignId('zone_principale_id')->nullable()->constrained('zones')->onDelete('set null');
            $table->enum('role', ['garde_forestier', 'technicien', 'superviseur', 'coordinateur', 'veterinaire', 'chercheur'])->default('garde_forestier');
            $table->enum('grade', ['agent', 'chef_equipe', 'responsable_zone', 'directeur'])->default('agent');

            // Statut et disponibilité
            $table->enum('statut', ['actif', 'conge', 'mission', 'formation', 'suspendu', 'inactif'])->default('actif');
            $table->boolean('disponible_urgence')->default(true);
            $table->json('competences')->nullable(); // Liste des compétences

            // Localisation temps réel (pour les agents sur le terrain)
            $table->decimal('derniere_latitude', 10, 8)->nullable();
            $table->decimal('derniere_longitude', 11, 8)->nullable();
            $table->timestamp('derniere_position_at')->nullable();
            $table->boolean('localisation_active')->default(false);

            // Équipement
            $table->string('numero_radio')->nullable();
            $table->json('equipements_assignes')->nullable();

            // Dates
            $table->date('date_embauche')->nullable();
            $table->date('date_fin_contrat')->nullable();

            $table->text('notes')->nullable();
            $table->string('photo_url')->nullable();
            $table->timestamps();

            $table->index(['zone_principale_id', 'statut']);
            $table->index(['role', 'statut']);
            $table->index('disponible_urgence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
