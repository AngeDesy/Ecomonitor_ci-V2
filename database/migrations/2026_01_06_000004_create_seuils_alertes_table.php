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
        Schema::create('seuils_alertes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('parametre'); // Nom du champ dans mesures (ex: temperature_air, pm25)
            $table->string('unite');
            $table->foreignId('zone_id')->nullable()->constrained('zones')->onDelete('cascade');

            // Seuils par niveau de gravité
            $table->decimal('seuil_info_min', 10, 3)->nullable();
            $table->decimal('seuil_info_max', 10, 3)->nullable();
            $table->decimal('seuil_attention_min', 10, 3)->nullable();
            $table->decimal('seuil_attention_max', 10, 3)->nullable();
            $table->decimal('seuil_alerte_min', 10, 3)->nullable();
            $table->decimal('seuil_alerte_max', 10, 3)->nullable();
            $table->decimal('seuil_critique_min', 10, 3)->nullable();
            $table->decimal('seuil_critique_max', 10, 3)->nullable();

            // Configuration
            $table->boolean('actif')->default(true);
            $table->integer('duree_confirmation_minutes')->default(5); // Durée avant déclenchement
            $table->text('description')->nullable();
            $table->text('actions_recommandees')->nullable();
            $table->timestamps();

            $table->index(['parametre', 'actif']);
            $table->index(['zone_id', 'actif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seuils_alertes');
    }
};
