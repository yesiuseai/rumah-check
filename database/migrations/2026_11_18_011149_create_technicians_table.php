<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technicians', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialty'); // Spesialis AC, Kelistrikan, Plumbing, Atap & Sipil
            $table->string('certification_badge'); // Contoh: Tersertifikasi BNSP / Mitra Terverifikasi
            $table->string('phone_whatsapp');
            $table->string('area'); // Contoh: Batam Center, Tiban, Batu Aji
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->integer('completed_jobs')->default(0);
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technicians');
    }
};