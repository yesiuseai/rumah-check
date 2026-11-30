<?php

namespace Database\Seeders;

use App\Models\ApplianceCatalog;
use App\Models\HomeAsset;
use App\Models\MaintenanceLog;
use App\Models\Property;
use App\Models\Technician;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Demo Pemilik Rumah
        $user = User::create([
            'name' => 'Hendra Pratama',
            'email' => 'demo@rumahcheck.id',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Paspor Rumah Digital Utama
        $property = Property::create([
            'user_id' => $user->id,
            'passport_code' => 'RC-BTM-2026-0842',
            'name' => 'Cluster Orchard Park Blok C-12',
            'property_type' => 'Rumah Tinggal',
            'address' => 'Jl. Orchard Boulevard, Belian, Kec. Batam Kota',
            'city' => 'Batam',
            'building_area' => 95,
            'built_year' => 2022,
            'health_score' => 88,
        ]);

        // 3. Isi Katalog Standar Populer (Curated Catalog)
        $catalogs = [
            [
                'serial_code' => 'CS-ZN5WKP',
                'brand' => 'Panasonic',
                'category' => 'AC & Ventilasi',
                'product_name' => 'AC Split Panasonic Standard 1/2 PK R32',
                'capacity_spec' => '0.5 PK (5.000 Btu/h)',
                'power_watt' => '350 Watt',
                'refrigerant_or_type' => 'Freon R32 Eco Tough',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Standar SNI & Pabrikan: Cuci evaporator indoor & kondensor outdoor setiap 3 bulan, cek tekanan freon R32 (140-150 psi), dan bersihkan selang drainase.',
                'is_verified' => true,
                'source' => 'curated',
            ],
            [
                'serial_code' => 'FTKQ20UVM4',
                'brand' => 'Daikin',
                'category' => 'AC & Ventilasi',
                'product_name' => 'AC Daikin Flash Inverter 3/4 PK',
                'capacity_spec' => '0.75 PK (7.100 Btu/h)',
                'power_watt' => '510 Watt',
                'refrigerant_or_type' => 'Freon R32 Inverter',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Cuci steam unit setiap 3 bulan, periksa arus ampere kompresor inverter, dan pastikan MCB khusus terpasang.',
                'is_verified' => true,
                'source' => 'curated',
            ],
            [
                'serial_code' => 'PS-128BIT',
                'brand' => 'Shimizu',
                'category' => 'Plumbing & Air',
                'product_name' => 'Pompa Sumur Dangkal Otomatis Shimizu',
                'capacity_spec' => 'Total Head 33 Meter (34 L/menit)',
                'power_watt' => '125 Watt',
                'refrigerant_or_type' => 'Motor Gulungan Tembaga + Thermal Protector',
                'recommended_interval_months' => 6,
                'maintenance_standard_note' => 'Periksa kebocoran mechanical seal, bersihkan katup tusen klep, dan cek pressure switch setiap 6 bulan.',
                'is_verified' => true,
                'source' => 'curated',
            ],
            [
                'serial_code' => 'AN2-15RS',
                'brand' => 'Ariston',
                'category' => 'Plumbing & Air',
                'product_name' => 'Water Heater Listrik Ariston Andris2 15L',
                'capacity_spec' => 'Kapasitas Tangki 15 Liter',
                'power_watt' => '350 Watt',
                'refrigerant_or_type' => 'Titanium Enamel + ELCB Pengaman Anti-Setrum',
                'recommended_interval_months' => 12,
                'maintenance_standard_note' => 'Standar Keselamatan Listrik: Uji tombol ELCB tiap bulan, kuras endapan kapur tangki dan cek anoda magnesium tiap 12 bulan.',
                'is_verified' => true,
                'source' => 'curated',
            ],
            [
                'serial_code' => 'DOMAE-MCB-16A',
                'brand' => 'Schneider Electric',
                'category' => 'Kelistrikan',
                'product_name' => 'Panel Box & MCB Domae 1 Phase 16A (3.500 VA)',
                'capacity_spec' => 'Breaking Capacity 4.5 kA (SNI 04-6507)',
                'power_watt' => 'Maksimal 3.520 Watt',
                'refrigerant_or_type' => 'Kurva C + ELCB 30mA',
                'recommended_interval_months' => 12,
                'maintenance_standard_note' => 'Standar PUIL 2011: Kencangkan baut terminal kabel dengan obeng torsi, cek suhu kabel (thermal check), dan uji trip ELCB setiap 12 bulan.',
                'is_verified' => true,
                'source' => 'curated',
            ],
            [
                'serial_code' => 'TB-110-PENGUIN',
                'brand' => 'Penguin',
                'category' => 'Plumbing & Air',
                'product_name' => 'Tangki Air (Toren) Polyethylene 1.050 Liter',
                'capacity_spec' => '1.050 Liter (Tinggi 1.385 mm)',
                'power_watt' => 'Non-Listrik (Radar Pelampung Otomatis)',
                'refrigerant_or_type' => 'Rotamould 4 Lapis Anti-Lumut UV20',
                'recommended_interval_months' => 6,
                'maintenance_standard_note' => 'Kuras endapan lumpur dasar tangki setiap 6 bulan, cek pelampung radar otomatis dan kekencangan pipa bulkhead.',
                'is_verified' => true,
                'source' => 'curated',
            ],
        ];

        foreach ($catalogs as $cat) {
            ApplianceCatalog::create($cat);
        }

        // 4. Data Teknisi Spesialis Terverifikasi di Batam
        $tech1 = Technician::create([
            'name' => 'Budi Santoso (Batam Cool Tech)',
            'specialty' => 'AC & Ventilasi',
            'certification_badge' => 'Tersertifikasi BNSP Tata Udara',
            'phone_whatsapp' => '6281270001122',
            'area' => 'Batam Center & Bengkong',
            'rating' => 4.9,
            'completed_jobs' => 148,
            'is_verified' => true,
        ]);

        $tech2 = Technician::create([
            'name' => 'Irwan Setiawan (Kepri Elektro)',
            'specialty' => 'Kelistrikan',
            'certification_badge' => 'Sertifikat Kompetensi PUIL / K3 Listrik',
            'phone_whatsapp' => '6281364003344',
            'area' => 'Seluruh Wilayah Batam',
            'rating' => 4.8,
            'completed_jobs' => 96,
            'is_verified' => true,
        ]);

        $tech3 = Technician::create([
            'name' => 'Rizky Maulana (Tirta Mandiri Batam)',
            'specialty' => 'Plumbing & Air',
            'certification_badge' => 'Mitra Spesialis Pompa & Sanitasi',
            'phone_whatsapp' => '6285272005566',
            'area' => 'Tiban, Sekupang & Batu Aji',
            'rating' => 4.9,
            'completed_jobs' => 112,
            'is_verified' => true,
        ]);

        // 5. Tambahkan 3 Aset Rumah Contoh ke Paspor Rumah
        $acCatalog = ApplianceCatalog::where('serial_code', 'CS-ZN5WKP')->first();
        $mcbCatalog = ApplianceCatalog::where('serial_code', 'DOMAE-MCB-16A')->first();
        $pumpCatalog = ApplianceCatalog::where('serial_code', 'PS-128BIT')->first();

        $asset1 = HomeAsset::create([
            'property_id' => $property->id,
            'appliance_catalog_id' => $acCatalog->id,
            'serial_code_input' => 'CS-ZN5WKP',
            'asset_name' => 'AC Kamar Tidur Utama',
            'category' => 'AC & Ventilasi',
            'brand_model' => 'Panasonic CS-ZN5WKP (0.5 PK)',
            'room_location' => 'Kamar Utama Lantai 2',
            'installation_date' => Carbon::now()->subMonths(14),
            'last_service_date' => Carbon::now()->subMonths(2)->subDays(20),
            'next_service_date' => Carbon::now()->addDays(10), // Segera servis (Perlu Perhatian)
            'service_interval_months' => 3,
            'condition_status' => 'Perlu Perhatian',
            'technical_specs_json' => [
                'capacity_spec' => $acCatalog->capacity_spec,
                'power_watt' => $acCatalog->power_watt,
                'refrigerant_or_type' => $acCatalog->refrigerant_or_type,
                'maintenance_standard_note' => $acCatalog->maintenance_standard_note,
            ],
        ]);

        $asset2 = HomeAsset::create([
            'property_id' => $property->id,
            'appliance_catalog_id' => $mcbCatalog->id,
            'serial_code_input' => 'DOMAE-MCB-16A',
            'asset_name' => 'Panel Listrik Utama & ELCB',
            'category' => 'Kelistrikan',
            'brand_model' => 'Schneider Electric Domae 16A',
            'room_location' => 'Ruang Tengah / Teras Dalam',
            'installation_date' => Carbon::now()->subYears(2),
            'last_service_date' => Carbon::now()->subMonths(1),
            'next_service_date' => Carbon::now()->addMonths(11),
            'service_interval_months' => 12,
            'condition_status' => 'Prima',
            'technical_specs_json' => [
                'capacity_spec' => $mcbCatalog->capacity_spec,
                'power_watt' => $mcbCatalog->power_watt,
                'refrigerant_or_type' => $mcbCatalog->refrigerant_or_type,
                'maintenance_standard_note' => $mcbCatalog->maintenance_standard_note,
            ],
        ]);

        $asset3 = HomeAsset::create([
            'property_id' => $property->id,
            'appliance_catalog_id' => $pumpCatalog->id,
            'serial_code_input' => 'PS-128BIT',
            'asset_name' => 'Pompa Pendorong Toren',
            'category' => 'Plumbing & Air',
            'brand_model' => 'Shimizu PS-128BIT',
            'room_location' => 'Area Servis Belakang',
            'installation_date' => Carbon::now()->subMonths(18),
            'last_service_date' => Carbon::now()->subMonths(7),
            'next_service_date' => Carbon::now()->subDays(12), // Sudah lewat jadwal
            'service_interval_months' => 6,
            'condition_status' => 'Jatuh Tempo',
            'technical_specs_json' => [
                'capacity_spec' => $pumpCatalog->capacity_spec,
                'power_watt' => $pumpCatalog->power_watt,
                'refrigerant_or_type' => $pumpCatalog->refrigerant_or_type,
                'maintenance_standard_note' => $pumpCatalog->maintenance_standard_note,
            ],
        ]);

        // 6. Tambahkan Riwayat Servis Terverifikasi (Dengan Garansi 30 Hari)
        MaintenanceLog::create([
            'home_asset_id' => $asset2->id,
            'technician_id' => $tech2->id,
            'ticket_number' => 'SRV-2026-1001',
            'service_date' => Carbon::now()->subDays(12),
            'service_type' => 'Inspeksi & Pengencangan Terminal PUIL',
            'work_description' => 'Pengecekan beban arus tiap grup MCB, pengencangan baut terminal tembaga, dan uji fungsi tombol trip ELCB anti-kontak.',
            'parts_replaced' => 'Tidak ada (Semua komponen normal)',
            'cost' => 150000,
            'warranty_valid_until' => Carbon::now()->addDays(18), // Garansi masih aktif!
            'status' => 'Selesai & Terverifikasi',
        ]);

        MaintenanceLog::create([
            'home_asset_id' => $asset1->id,
            'technician_id' => $tech1->id,
            'ticket_number' => 'SRV-2026-0894',
            'service_date' => Carbon::now()->subMonths(2)->subDays(20),
            'service_type' => 'Perawatan Rutin Cuci Steam AC',
            'work_description' => 'Cuci bersih unit indoor & outdoor menggunakan jet cleaner, vakum saluran pembuangan air, dan pengukuran tekanan Freon R32 (145 psi).',
            'parts_replaced' => 'Filter udara dibersihkan',
            'cost' => 85000,
            'warranty_valid_until' => Carbon::now()->subMonths(1)->subDays(20),
            'status' => 'Selesai & Terverifikasi',
        ]);

        $property->recalculateHealthScore();
    }
}