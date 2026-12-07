<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')
                  ->unique()
                  ->constrained('shipment_requests')
                  ->restrictOnDelete();
            $table->string('shipment_number', 50)->unique();
            $table->foreignId('voyage_id')
                  ->nullable()
                  ->constrained('voyages')
                  ->nullOnDelete();
            $table->foreignId('origin_id')
                  ->constrained('locations')
                  ->restrictOnDelete();
            $table->foreignId('destination_id')
                  ->constrained('locations')
                  ->restrictOnDelete();
            $table->string('receiver_name');
            $table->string('receiver_phone', 30);
            $table->text('receiver_address');
            $table->string('receiver_country', 100);
            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('estimated_arrival')->nullable();
            $table->enum('status', ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'])
                  ->default('CREATED');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};