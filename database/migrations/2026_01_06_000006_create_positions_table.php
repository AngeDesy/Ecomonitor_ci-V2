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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained('animaux')->onDelete('cascade');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('altitude_m', 8, 2)->nullable();
            $table->decimal('precision_m', 8, 2)->nullable(); // Précision GPS en mètres
            $table->timestamp('date_position');

            // Données de mouvement
            $table->decimal('vitesse_kmh', 6, 2)->nullable();
            $table->integer('direction_degres')->nullable(); // 0-360
            $table->decimal('distance_depuis_precedent_m', 10, 2)->nullable();

            // Contexte
            $table->foreignId('zone_id')->nullable()->constrained('zones')->onDelete('set null');
            $table->boolean('hors_zone_habituelle')->default(false);
            $table->boolean('zone_dangereuse')->default(false); // Proche des limites du parc, braconnage...

            // Source des données
            $table->enum('source', ['gps_collier', 'rfid', 'observation_visuelle', 'camera_piege', 'drone', 'acoustique'])->default('gps_collier');
            $table->foreignId('observateur_id')->nullable()->constrained('users')->onDelete('set null');

            // Comportement observé
            $table->enum('activite', ['repos', 'deplacement', 'alimentation', 'chasse', 'reproduction', 'fuite', 'inconnu'])->default('inconnu');
            $table->text('notes')->nullable();

            // Qualité des données
            $table->boolean('donnees_valides')->default(true);
            $table->integer('niveau_batterie_traceur')->nullable();
            $table->timestamps();

            $table->index(['animal_id', 'date_position']);
            $table->index(['zone_id', 'date_position']);
            $table->index('date_position');
            $table->index(['hors_zone_habituelle', 'zone_dangereuse']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
