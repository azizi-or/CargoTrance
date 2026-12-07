<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyage_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voyage_id')
                  ->constrained('voyages')
                  ->cascadeOnDelete();
            $table->foreignId('location_id')
                  ->constrained('locations')
                  ->restrictOnDelete();
            $table->unsignedInteger('stop_order');
            $table->dateTime('estimated_arrival');
            $table->dateTime('estimated_departure');
            $table->dateTime('actual_arrival')->nullable();
            $table->dateTime('actual_departure')->nullable();
            $table->timestamps();

            // Kombinasi voyage_id dan stop_order harus unik agar urutan transit tidak ganda
            $table->unique(['voyage_id', 'stop_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyage_stops');
    }
};