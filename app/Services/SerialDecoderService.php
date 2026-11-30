<?php

namespace App\Services;

use App\Models\ApplianceCatalog;

class SerialDecoderService
{
    /**
     * Mencari atau mendekode kode serial pabrikan secara otomatis.
     */
    public function lookup(string $rawCode): array
    {
        $code = strtoupper(trim(preg_replace('/\s+/', '', $rawCode)));

        if (empty($code)) {
            return ['found' => false, 'message' => 'Kode serial kosong.'];
        }

        // LAPIS 1: Cek langsung ke database katalog (Curated / Self-Learning)
        $catalog = ApplianceCatalog::where('serial_code', $code)->first();
        if ($catalog) {
            return [
                'found' => true,
                'source' => $catalog->source,
                'is_verified' => $catalog->is_verified,
                'data' => [
                    'catalog_id' => $catalog->id,
                    'serial_code' => $catalog->serial_code,
                    'brand' => $catalog->brand,
                    'category' => $catalog->category,
                    'product_name' => $catalog->product_name,
                    'capacity_spec' => $catalog->capacity_spec,
                    'power_watt' => $catalog->power_watt,
                    'refrigerant_or_type' => $catalog->refrigerant_or_type,
                    'recommended_interval_months' => $catalog->recommended_interval_months,
                    'maintenance_standard_note' => $catalog->maintenance_standard_note,
                ]
            ];
        }

        // LAPIS 2: Smart Prefix Decoder (Deteksi pola kode elektronik umum di Indonesia)
        $decoded = $this->decodePattern($code);
        if ($decoded) {
            return [
                'found' => true,
                'source' => 'decoder',
                'is_verified' => true,
                'data' => array_merge(['catalog_id' => null, 'serial_code' => $code], $decoded)
            ];
        }

        // LAPIS 3: Tidak ditemukan -> Siap untuk Self-Learning oleh user
        return [
            'found' => false,
            'source' => 'user_input',
            'message' => 'Kode serial baru terdeteksi. Silakan lengkapi detail di bawah, sistem akan menyimpannya otomatis untuk referensi masa depan.'
        ];
    }

    /**
     * Menerjemahkan pola kode pabrikan populer (Panasonic, Daikin, LG, Sharp, Shimizu, Schneider)
     */
    private function decodePattern(string $code): ?array
    {
        // 1. Pola AC Panasonic (Contoh: CS-ZN5WKP, CS-PU9XKP, CS-YN12WKJ)
        if (preg_match('/^CS-([A-Z]{2})(\d{1,2})([A-Z0-9]+)$/', $code, $m)) {
            $series = $m[1];
            $btuCode = (int) $m[2];
            $pkMap = [
                5 => ['0.5 PK (5.000 Btu/h)', '350 Watt'],
                7 => ['0.75 PK (7.000 Btu/h)', '530 Watt'],
                9 => ['1 PK (9.000 Btu/h)', '760 Watt'],
                12 => ['1.5 PK (12.000 Btu/h)', '1.050 Watt'],
                18 => ['2 PK (18.000 Btu/h)', '1.660 Watt'],
            ];
            $spec = $pkMap[$btuCode] ?? ['Kapasitas Standar', 'Sesuai Label Unit'];
            $typeLabel = in_array($series, ['PU', 'XU', 'RU']) ? 'Inverter' : 'Standard Non-Inverter';

            return [
                'brand' => 'Panasonic',
                'category' => 'AC & Ventilasi',
                'product_name' => "AC Split Panasonic {$typeLabel} ({$spec[0]})",
                'capacity_spec' => $spec[0],
                'power_watt' => $spec[1],
                'refrigerant_or_type' => 'Freon R32 Eco Tough',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Standar SNI/Pabrikan: Cuci evaporator & filter setiap 3 bulan sekali, cek tekanan freon R32 dan pembersihan saluran drainase.'
            ];
        }

        // 2. Pola AC Daikin (Contoh: FTC15NV14, FTKQ20UVM4)
        if (preg_match('/^FT([A-Z]{1,2})(\d{2})/', $code, $m)) {
            $isInverter = str_contains($m[1], 'K');
            $capNum = (int) $m[2];
            $pk = match (true) {
                $capNum <= 15 => '0.5 PK (5.000 Btu/h)',
                $capNum <= 20 => '0.75 PK (7.100 Btu/h)',
                $capNum <= 25 => '1 PK (9.000 Btu/h)',
                $capNum <= 35 => '1.5 PK (12.000 Btu/h)',
                default => '2 PK+',
            };

            return [
                'brand' => 'Daikin',
                'category' => 'AC & Ventilasi',
                'product_name' => 'AC Split Daikin ' . ($isInverter ? 'Flash Inverter' : 'Standard Thailand'),
                'capacity_spec' => $pk,
                'power_watt' => $isInverter ? '310 - 750 Watt (Inverter)' : '380 - 800 Watt',
                'refrigerant_or_type' => 'Freon R32',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Cuci unit indoor/outdoor setiap 3 bulan, periksa modul PCB (khusus inverter) dan pastikan tegangan listrik stabil.'
            ];
        }

        // 3. Pola AC LG (Contoh: T06EV4, H05TN4)
        if (preg_match('/^[TH](\d{2})[A-Z]{2}\d/', $code, $m)) {
            $num = (int) $m[1];
            $pk = $num <= 6 ? '0.5 PK' : ($num <= 10 ? '1 PK' : '1.5 PK');
            return [
                'brand' => 'LG',
                'category' => 'AC & Ventilasi',
                'product_name' => "AC Split LG Dual Cool / Hercules ({$pk})",
                'capacity_spec' => $pk,
                'power_watt' => '260 - 780 Watt',
                'refrigerant_or_type' => 'Freon R32',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Pembersihan filter anti-bakteri tiap 2 minggu mandiri, cuci steam menyeluruh tiap 3 bulan.'
            ];
        }

        // 4. Pola AC Sharp (Contoh: AH-A5ZCY, AH-AP9SSY)
        if (preg_match('/^AH-([A-Z]+)(\d{1,2})/', $code, $m)) {
            $num = (int) $m[2];
            $pk = $num <= 5 ? '0.5 PK' : ($num <= 9 ? '1 PK' : '1.5 PK');
            return [
                'brand' => 'Sharp',
                'category' => 'AC & Ventilasi',
                'product_name' => "AC Split Sharp Plasmacluster / Sayonara Panas ({$pk})",
                'capacity_spec' => $pk,
                'power_watt' => '330 - 800 Watt',
                'refrigerant_or_type' => 'Freon R32',
                'recommended_interval_months' => 3,
                'maintenance_standard_note' => 'Cuci rutin tiap 3 bulan dan bersihkan generator ion Plasmacluster.'
            ];
        }

        // 5. Pola Pompa Air Shimizu (Contoh: PS-128BIT, PC-260BIT)
        if (preg_match('/^(PS|PC)-(\d{3})/', $code, $m)) {
            $isJetPump = $m[1] === 'PC';
            return [
                'brand' => 'Shimizu',
                'category' => 'Plumbing & Air',
                'product_name' => $isJetPump ? "Pompa Sumur Dalam (Jet Pump) {$code}" : "Pompa Air Sumur Dangkal {$code}",
                'capacity_spec' => $isJetPump ? 'Daya Hisap 30 Meter' : 'Daya Hisap 9 Meter',
                'power_watt' => $isJetPump ? '250 Watt' : '125 Watt',
                'refrigerant_or_type' => 'Kapasitor & Otomatis Pressure Switch',
                'recommended_interval_months' => 6,
                'maintenance_standard_note' => 'Standar Perawatan: Cek tekanan tabung angin, bersihkan impeller/saringan pasir, dan cek seal karet setiap 6 bulan.'
            ];
        }

        return null;
    }
}