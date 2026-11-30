<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('appliance_catalog_id')->nullable()->constrained()->onDelete('set null');
            $table->string('serial_code_input')->nullable(); // Kode serial yang diinput user
            $table->string('asset_name'); // Contoh: AC Kamar Utama
            $table->string('category'); // AC & Ventilasi, Kelistrikan, Plumbing & Air, Struktur & Atap
            $table->string('brand_model')->nullable(); // Contoh: Panasonic CS-ZN5WKP
            $table->string('room_location'); // Contoh: Kamar Tidur Utama Lantai 2
            $table->date('installation_date')->nullable();
            $table->date('last_service_date')->nullable();
            $table->date('next_service_date')->nullable();
            $table->integer('service_interval_months')->default(3);
            $table->enum('condition_status', ['Prima', 'Perlu Perhatian', 'Jatuh Tempo'])->default('Prima');
            $table->text('technical_specs_json')->nullable(); // Menyimpan detail pelengkap
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_assets');
    }
};