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
        Schema::create('animaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->nullable(); // Nom individuel si connu
            $table->string('espece');
            $table->string('nom_scientifique')->nullable();
            $table->string('identifiant_unique')->unique(); // Code de tracking
            $table->enum('sexe', ['male', 'femelle', 'inconnu'])->default('inconnu');
            $table->date('date_naissance_estimee')->nullable();
            $table->integer('age_estime_annees')->nullable();
            $table->decimal('poids_kg', 6, 2)->nullable();

            // Classification
            $table->enum('categorie', ['mammifere', 'oiseau', 'reptile', 'amphibien', 'poisson', 'insecte'])->default('mammifere');
            $table->enum('statut_conservation', ['LC', 'NT', 'VU', 'EN', 'CR', 'EW', 'EX'])->default('LC');
            // LC=Least Concern, NT=Near Threatened, VU=Vulnerable, EN=Endangered, CR=Critically Endangered

            // Tracking
            $table->enum('type_traceur', ['collier_gps', 'puce_rfid', 'bague', 'photo_id', 'aucun'])->default('aucun');
            $table->string('numero_traceur')->nullable();
            $table->date('date_pose_traceur')->nullable();
            $table->integer('batterie_traceur_pct')->nullable();

            // Santé
            $table->enum('etat_sante', ['bon', 'moyen', 'mauvais', 'critique', 'inconnu'])->default('inconnu');
            $table->text('notes_sante')->nullable();
            $table->date('dernier_examen')->nullable();

            // Zone habituelle
            $table->foreignId('zone_principale_id')->nullable()->constrained('zones')->onDelete('set null');

            // Statut
            $table->enum('statut', ['suivi_actif', 'suivi_inactif', 'disparu', 'decede', 'relache'])->default('suivi_actif');
            $table->text('notes')->nullable();
            $table->string('photo_url')->nullable();
            $table->timestamps();

            $table->index(['espece', 'statut']);
            $table->index(['zone_principale_id', 'statut']);
            $table->index('statut_conservation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animaux');
    }
};
