<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->nullable()
                  ->unique()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('customer_code', 30)->unique();
            $table->string('customer_name');
            $table->enum('customer_type', ['individual', 'company'])->default('individual');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('country', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};