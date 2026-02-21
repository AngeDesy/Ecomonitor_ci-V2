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
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onDelete('cascade');
            $table->timestamp('date_mesure');

            // Données météorologiques
            $table->decimal('temperature_air', 5, 2)->nullable(); // °C
            $table->decimal('humidite_air', 5, 2)->nullable(); // %
            $table->decimal('pression_atmospherique', 7, 2)->nullable(); // hPa
            $table->decimal('vitesse_vent', 6, 2)->nullable(); // km/h
            $table->integer('direction_vent')->nullable(); // degrés (0-360)
            $table->decimal('precipitation', 6, 2)->nullable(); // mm
            $table->decimal('rayonnement_solaire', 7, 2)->nullable(); // W/m²
            $table->decimal('indice_uv', 4, 2)->nullable();

            // Qualité de l'air
            $table->decimal('pm25', 7, 2)->nullable(); // µg/m³
            $table->decimal('pm10', 7, 2)->nullable(); // µg/m³
            $table->decimal('co2', 8, 2)->nullable(); // ppm
            $table->decimal('co', 6, 2)->nullable(); // ppm
            $table->decimal('no2', 6, 3)->nullable(); // ppm
            $table->decimal('o3', 6, 3)->nullable(); // ppm
            $table->integer('indice_qualite_air')->nullable(); // IQA (0-500)

            // Données hydrologiques
            $table->decimal('temperature_eau', 5, 2)->nullable(); // °C
            $table->decimal('niveau_eau', 6, 2)->nullable(); // m
            $table->decimal('ph_eau', 4, 2)->nullable();
            $table->decimal('oxygene_dissous', 5, 2)->nullable(); // mg/L
            $table->decimal('turbidite', 7, 2)->nullable(); // NTU
            $table->decimal('conductivite', 8, 2)->nullable(); // µS/cm

            // Données sol
            $table->decimal('temperature_sol', 5, 2)->nullable(); // °C
            $table->decimal('humidite_sol', 5, 2)->nullable(); // %
            $table->decimal('ph_sol', 4, 2)->nullable();

            // Biodiversité (détection acoustique/mouvement)
            $table->integer('niveau_sonore_db')->nullable(); // dB
            $table->boolean('detection_mouvement')->default(false);
            $table->json('sons_detectes')->nullable(); // Classification IA des sons

            // Métadonnées
            $table->boolean('donnees_valides')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['station_id', 'date_mesure']);
            $table->index('date_mesure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
