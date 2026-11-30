<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appliance_catalogs', function (Blueprint $table) {
            $table->id();
            $table->string('serial_code')->unique(); // Contoh: CS-ZN5WKP
            $table->string('brand'); // Contoh: Panasonic
            $table->string('category'); // Contoh: Pendingin Ruangan (AC)
            $table->string('product_name'); // Contoh: AC Split Standard 1/2 PK R32
            $table->string('capacity_spec')->nullable(); // Contoh: 0.5 PK (5.000 Btu/h)
            $table->string('power_watt')->nullable(); // Contoh: 350 Watt
            $table->string('refrigerant_or_type')->nullable(); // Contoh: Freon R32 Eco Tough
            $table->integer('recommended_interval_months')->default(3); // Standar servis (bulan)
            $table->text('maintenance_standard_note')->nullable(); // Panduan standar perawatan
            
            // Tambahan untuk Hybrid Smart Catalog:
            $table->boolean('is_verified')->default(true); // true = resmi, false = inputan baru dari user
            $table->string('source')->default('curated'); // curated | decoder | user_input
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appliance_catalogs');
    }
};