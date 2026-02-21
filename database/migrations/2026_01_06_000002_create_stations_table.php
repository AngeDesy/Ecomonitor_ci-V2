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
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code_station')->unique();
            $table->text('description')->nullable();
            $table->foreignId('zone_id')->constrained('zones')->onDelete('cascade');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('altitude_m', 8, 2)->nullable();
            $table->enum('type_station', ['meteorologique', 'qualite_air', 'hydrologique', 'multifonction'])->default('multifonction');
            $table->json('capteurs_installes')->nullable(); // Liste des types de capteurs
            $table->enum('source_energie', ['solaire', 'batterie', 'hybride', 'secteur'])->default('solaire');
            $table->integer('niveau_batterie')->nullable(); // Pourcentage
            $table->enum('connectivite', ['lora', 'gsm', 'satellite', 'wifi'])->default('gsm');
            $table->enum('statut', ['actif', 'maintenance', 'hors_service', 'deconnecte'])->default('actif');
            $table->timestamp('derniere_communication')->nullable();
            $table->timestamp('date_installation')->nullable();
            $table->timestamps();

            $table->index(['zone_id', 'statut']);
            $table->index('derniere_communication');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
