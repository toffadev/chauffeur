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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('availability_id')->constrained()->onDelete('cascade');
            $table->string('nom_client');
            $table->string('telephone');
            $table->string('email');
            $table->string('lieu_depart');
            $table->string('destination');
            $table->float('distance_km')->nullable();
            $table->decimal('montant', 10, 2);
            $table->enum('statut', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->string('stripe_session_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
