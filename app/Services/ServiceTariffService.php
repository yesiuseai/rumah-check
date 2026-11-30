<?php

namespace App\Services;

class ServiceTariffService
{
    /**
     * Daftar Tarif Jasa Baku Standar RumahCheck (Terkunci Sistem)
     */
    public static function getStandardPackages(): array
    {
        return [
            'AC_CUCI_STD' => [
                'code' => 'AC_CUCI_STD',
                'category' => 'AC & Ventilasi',
                'name' => 'Cuci Steam Rutin AC Split (0.5 - 1 PK)',
                'base_fee' => 85000,
                'default_desc' => 'Cuci steam unit indoor & outdoor, pembersihan filter, vakum saluran drainase, dan pengecekan tekanan freon.',
            ],
            'AC_CUCI_LARGE' => [
                'code' => 'AC_CUCI_LARGE',
                'category' => 'AC & Ventilasi',
                'name' => 'Cuci Steam Rutin AC Split (1.5 - 2 PK)',
                'base_fee' => 110000,
                'default_desc' => 'Cuci steam menyeluruh unit kapasitas besar, pengecekan ampere kompresor, dan pembersihan drainase.',
            ],
            'AC_REPAIR' => [
                'code' => 'AC_REPAIR',
                'category' => 'AC & Ventilasi',
                'name' => 'Perbaikan Kebocoran / Pengisian Freon R32',
                'base_fee' => 175000,
                'default_desc' => 'Pengecekan titik kebocoran pipa/nepel, vakum sistem, dan penambahan tekanan Freon R32 sesuai standar.',
            ],
            'EL_INSPECTION' => [
                'code' => 'EL_INSPECTION',
                'category' => 'Kelistrikan',
                'name' => 'Inspeksi Panel MCB & Uji ELCB (Standar PUIL)',
                'base_fee' => 150000,
                'default_desc' => 'Pengencangan terminal kabel tembaga, pengukuran beban arus tiap grup MCB, dan uji fungsi trip ELCB 30mA.',
            ],
            'PLUMB_PUMP' => [
                'code' => 'PLUMB_PUMP',
                'category' => 'Plumbing & Air',
                'name' => 'Servis & Kalibrasi Pompa Air / Otomatis',
                'base_fee' => 120000,
                'default_desc' => 'Pembersihan impeller, pengecekan katup tusen klep, kalibrasi pressure switch, dan cek kebocoran seal.',
            ],
            'PLUMB_TOREN' => [
                'code' => 'PLUMB_TOREN',
                'category' => 'Plumbing & Air',
                'name' => 'Kuras Tangki Air (Toren) & Cek Pelampung',
                'base_fee' => 135000,
                'default_desc' => 'Pengurasan endapan lumpur dasar tangki, penyikatan dinding dalam, dan pengecekan radar pelampung otomatis.',
            ],
            'GEN_INSPECTION' => [
                'code' => 'GEN_INSPECTION',
                'category' => 'Umum',
                'name' => 'Inspeksi & Perawatan Berkala Umum',
                'base_fee' => 100000,
                'default_desc' => 'Pemeriksaan fungsi fisik, kelistrikan, dan kelayakan operasional perangkat sesuai standar keselamatan.',
            ],
        ];
    }

    public static function findPackage(string $code): array
    {
        $packages = self::getStandardPackages();
        return $packages[$code] ?? $packages['GEN_INSPECTION'];
    }
}