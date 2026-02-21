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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->string('code_alerte')->unique();
            $table->string('titre');
            $table->text('description');

            // Classification
            $table->enum('type', [
                'environnementale',      // Pollution, feu, inondation
                'animale',               // Animal en danger, hors zone
                'securite',              // Braconnage, intrusion
                'equipement',            // Panne station, batterie faible
                'meteo',                 // Tempête, canicule
                'sante_animale'          // Maladie détectée
            ])->default('environnementale');

            $table->enum('niveau', ['info', 'attention', 'alerte', 'critique'])->default('attention');
            $table->enum('statut', ['nouvelle', 'vue', 'en_cours', 'resolue', 'fermee', 'fausse_alerte'])->default('nouvelle');

            // Localisation
            $table->foreignId('zone_id')->nullable()->constrained('zones')->onDelete('set null');
            $table->foreignId('station_id')->nullable()->constrained('stations')->onDelete('set null');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Liens optionnels
            $table->foreignId('animal_id')->nullable()->constrained('animaux')->onDelete('set null');
            $table->foreignId('mesure_id')->nullable()->constrained('mesures')->onDelete('set null');
            $table->foreignId('seuil_alerte_id')->nullable()->constrained('seuils_alertes')->onDelete('set null');

            // Données déclencheur
            $table->string('parametre_concerne')->nullable(); // Ex: temperature_air, pm25
            $table->decimal('valeur_declencheur', 12, 4)->nullable();
            $table->decimal('seuil_depasse', 12, 4)->nullable();
            $table->json('donnees_contexte')->nullable(); // Données additionnelles JSON

            // Source de détection
            $table->enum('source_detection', ['capteur', 'ia', 'agent', 'systeme', 'externe'])->default('capteur');
            $table->decimal('score_confiance_ia', 5, 2)->nullable(); // Score IA 0-100

            // Gestion
            $table->foreignId('agent_assigne_id')->nullable()->constrained('agents')->onDelete('set null');
            $table->foreignId('cree_par_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('date_detection');
            $table->timestamp('date_prise_en_charge')->nullable();
            $table->timestamp('date_resolution')->nullable();

            // Résolution
            $table->text('actions_prises')->nullable();
            $table->text('rapport_resolution')->nullable();

            $table->timestamps();

            $table->index(['type', 'niveau', 'statut']);
            $table->index(['zone_id', 'statut']);
            $table->index(['statut', 'date_detection']);
            $table->index('agent_assigne_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
