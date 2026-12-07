<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vessels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_id')
                  ->constrained('carriers')
                  ->restrictOnDelete();
            $table->string('vessel_name');
            $table->string('vessel_code', 30)->unique();
            $table->string('vessel_type', 100);
            $table->integer('capacity')->unsigned(); // Kapasitas muatan (misal dalam TEU / Ton)
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vessels');
    }
};