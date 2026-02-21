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
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('parc_naturel'); // Nom du parc (ex: Taï, Comoé, Banco)
            $table->decimal('superficie_km2', 10, 2)->nullable();
            $table->json('coordonnees_polygone')->nullable(); // GeoJSON du périmètre
            $table->decimal('centre_latitude', 10, 8)->nullable();
            $table->decimal('centre_longitude', 11, 8)->nullable();
            $table->enum('niveau_protection', ['strict', 'modere', 'tampon'])->default('modere');
            $table->enum('type_ecosysteme', ['foret_dense', 'savane', 'zone_humide', 'mangrove', 'mixte'])->default('foret_dense');
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index(['parc_naturel', 'actif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};
