<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->restrictOnDelete();
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->restrictOnDelete();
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
            $table->enum('request_channel', ['online', 'walk_in'])->default('online');
            $table->enum('status', ['PENDING', 'NEEDS_REVISION', 'APPROVED', 'REJECTED'])
                  ->default('PENDING');
            $table->text('notes')->nullable();
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_requests');
    }
};