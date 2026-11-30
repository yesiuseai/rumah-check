<?php

namespace Database\Seeders;

use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TechnicianAccountSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan user pemilik rumah ber-role 'owner'
        User::where('email', 'demo@rumahcheck.id')->update(['role' => 'owner']);

        // Buat Akun Login untuk Teknisi Terverifikasi (Budi Santoso)
        $techUser = User::firstOrCreate(
            ['email' => 'teknisi@rumahcheck.id'],
            [
                'name' => 'Budi Santoso (Batam Cool Tech)',
                'role' => 'technician',
                'password' => Hash::make('password123'),
            ]
        );

        // Hubungkan akun login dengan profil teknisi pertama di database
        $techProfile = Technician::first();
        if ($techProfile) {
            $techProfile->update(['user_id' => $techUser->id]);
        }
    }
}