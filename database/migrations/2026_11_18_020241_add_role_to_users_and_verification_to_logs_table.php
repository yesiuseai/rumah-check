<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom role pada tabel users ('owner' atau 'technician')
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('owner')->after('email');
        });

        // 2. Hubungkan profil technicians dengan akun login users
        Schema::table('technicians', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('set null');
        });

        // 3. Tambah status alur kerja & penanda sumber input pada maintenance_logs
        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->string('entry_source')->default('technician_verified')->after('service_type'); 
            // Nilai: 'technician_verified' (Resmi & Garansi) atau 'owner_manual' (Catatan Mandiri)
            
            $table->string('approval_status')->default('verified')->after('status');
            // Nilai: 'pending_technician' (Menunggu Teknisi), 'verified' (Terverifikasi), 'self_recorded' (Arsip Pribadi)
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->dropColumn(['entry_source', 'approval_status']);
        });

        Schema::table('technicians', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};