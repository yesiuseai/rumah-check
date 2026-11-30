<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('technician_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ticket_number')->unique(); // Contoh: SRV-20261118-01
            $table->date('service_date');
            $table->string('service_type'); // Perawatan Rutin, Perbaikan Kerusakan, Inspeksi Sertifikasi
            $table->text('work_description'); // Detail tindakan teknisi
            $table->text('parts_replaced')->nullable(); // Suku cadang yang diganti
            $table->decimal('cost', 12, 2)->default(0);
            $table->date('warranty_valid_until')->nullable(); // Otomatis +30 hari dari service_date
            $table->enum('status', ['Dijadwalkan', 'Selesai & Terverifikasi'])->default('Selesai & Terverifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};