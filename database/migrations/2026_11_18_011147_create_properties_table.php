<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('passport_code')->unique(); // Contoh: RC-BTM-2026-001
            $table->string('name'); // Contoh: Rumah Utama Batam Center
            $table->string('property_type')->default('Rumah Tinggal'); // Rumah Tinggal, Kost, Ruko
            $table->text('address');
            $table->string('city')->default('Batam');
            $table->integer('building_area')->nullable(); // Luas bangunan (m2)
            $table->year('built_year')->nullable();
            $table->integer('health_score')->default(100); // Skor kesehatan properti (0-100)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};