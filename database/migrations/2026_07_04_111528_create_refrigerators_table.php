<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refrigerators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_bank_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('location')->nullable();
            $table->decimal('temperature_range_min', 4, 2)->default(2.0);
            $table->decimal('temperature_range_max', 4, 2)->default(6.0);
            $table->enum('status', ['healthy', 'warning', 'critical'])->default('healthy');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refrigerators');
    }
};
