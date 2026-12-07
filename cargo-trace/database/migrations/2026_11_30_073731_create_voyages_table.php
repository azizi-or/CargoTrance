<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vessel_id')
                  ->constrained('vessels')
                  ->restrictOnDelete();
            $table->foreignId('origin_id')
                  ->constrained('locations')
                  ->restrictOnDelete();
            $table->foreignId('destination_id')
                  ->constrained('locations')
                  ->restrictOnDelete();
            $table->string('voyage_number', 50)->unique();
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->enum('status', ['SCHEDULED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'])
                  ->default('SCHEDULED');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};