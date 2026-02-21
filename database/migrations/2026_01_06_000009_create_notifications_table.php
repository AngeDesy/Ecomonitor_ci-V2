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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('alerte_id')->nullable()->constrained('alertes')->onDelete('cascade');

            $table->string('titre');
            $table->text('message');
            $table->enum('type', ['alerte', 'info', 'rappel', 'systeme', 'rapport'])->default('info');
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');

            // Canaux d'envoi
            $table->boolean('envoi_app')->default(true);
            $table->boolean('envoi_email')->default(false);
            $table->boolean('envoi_sms')->default(false);
            $table->boolean('envoi_push')->default(false);

            // Statut d'envoi par canal
            $table->timestamp('envoye_app_at')->nullable();
            $table->timestamp('envoye_email_at')->nullable();
            $table->timestamp('envoye_sms_at')->nullable();
            $table->timestamp('envoye_push_at')->nullable();

            // Lecture
            $table->boolean('lu')->default(false);
            $table->timestamp('lu_at')->nullable();

            // Action associée
            $table->string('action_url')->nullable();
            $table->json('action_data')->nullable();

            // Expiration
            $table->timestamp('expire_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'lu', 'created_at']);
            $table->index(['user_id', 'type']);
            $table->index(['priorite', 'lu']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
