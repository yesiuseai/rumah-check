<?php

namespace App\Http\Controllers;

use App\Models\ApplianceCatalog;
use App\Models\HomeAsset;
use App\Models\Property;
use App\Services\SerialDecoderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function __construct(private SerialDecoderService $decoderService)
    {
    }

    /**
     * Endpoint API untuk mengecek kode serial secara instan saat user mengetik di form
     */
    public function lookupSerial(Request $request)
    {
        $code = $request->query('code', '');
        $result = $this->decoderService->lookup($code);

        return response()->json($result);
    }

    /**
     * Simpan aset baru ke dalam Paspor Rumah Digital
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'serial_code_input' => 'nullable|string|max:100',
            'asset_name' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'brand_model' => 'nullable|string|max:150',
            'room_location' => 'required|string|max:100',
            'installation_date' => 'nullable|date',
            'last_service_date' => 'nullable|date',
            'service_interval_months' => 'required|integer|min:1|max:60',
            // Spesifikasi teknis pelengkap
            'capacity_spec' => 'nullable|string|max:100',
            'power_watt' => 'nullable|string|max:100',
            'refrigerant_or_type' => 'nullable|string|max:100',
            'maintenance_standard_note' => 'nullable|string|max:1000',
        ]);

        // Pastikan properti milik user yang sedang login
        $property = Property::where('id', $validated['property_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $catalogId = null;
        $cleanSerial = !empty($validated['serial_code_input'])
            ? strtoupper(trim(preg_replace('/\s+/', '', $validated['serial_code_input'])))
            : null;

        // Logika Hybrid Self-Learning Catalog
        if ($cleanSerial) {
            $existingCatalog = ApplianceCatalog::where('serial_code', $cleanSerial)->first();

            if ($existingCatalog) {
                $catalogId = $existingCatalog->id;
            } else {
                // Cek apakah terbaca oleh Smart Decoder atau benar-benar inputan baru
                $lookup = $this->decoderService->lookup($cleanSerial);
                $source = $lookup['found'] ? 'decoder' : 'user_input';
                $isVerified = $lookup['found'];

                // Ekstrak merek dari brand_model jika ada
                $brandGuess = explode(' ', trim($validated['brand_model'] ?? 'Umum'))[0];

                $newCatalog = ApplianceCatalog::create([
                    'serial_code' => $cleanSerial,
                    'brand' => $lookup['data']['brand'] ?? $brandGuess,
                    'category' => $validated['category'],
                    'product_name' => $validated['brand_model'] ?: $validated['asset_name'],
                    'capacity_spec' => $validated['capacity_spec'] ?? null,
                    'power_watt' => $validated['power_watt'] ?? null,
                    'refrigerant_or_type' => $validated['refrigerant_or_type'] ?? null,
                    'recommended_interval_months' => $validated['service_interval_months'],
                    'maintenance_standard_note' => $validated['maintenance_standard_note'] ?? 'Perawatan berkala sesuai standar SNI & pabrikan.',
                    'is_verified' => $isVerified,
                    'source' => $source,
                ]);

                $catalogId = $newCatalog->id;
            }
        }

        // Hitung tanggal servis berikutnya berdasarkan tanggal servis terakhir (atau tanggal pasang/hari ini)
        $baseDate = !empty($validated['last_service_date'])
            ? Carbon::parse($validated['last_service_date'])
            : (!empty($validated['installation_date']) ? Carbon::parse($validated['installation_date']) : Carbon::today());

        $nextServiceDate = $baseDate->copy()->addMonths((int) $validated['service_interval_months']);

        $asset = HomeAsset::create([
            'property_id' => $property->id,
            'appliance_catalog_id' => $catalogId,
            'serial_code_input' => $cleanSerial,
            'asset_name' => $validated['asset_name'],
            'category' => $validated['category'],
            'brand_model' => $validated['brand_model'] ?? null,
            'room_location' => $validated['room_location'],
            'installation_date' => $validated['installation_date'] ?? null,
            'last_service_date' => $validated['last_service_date'] ?? null,
            'next_service_date' => $nextServiceDate,
            'service_interval_months' => $validated['service_interval_months'],
            'condition_status' => 'Prima',
            'technical_specs_json' => [
                'capacity_spec' => $validated['capacity_spec'] ?? '-',
                'power_watt' => $validated['power_watt'] ?? '-',
                'refrigerant_or_type' => $validated['refrigerant_or_type'] ?? '-',
                'maintenance_standard_note' => $validated['maintenance_standard_note'] ?? 'Lakukan pemeriksaan rutin sesuai interval jadwal.',
            ],
        ]);

        // Sinkronisasi status kondisi & skor properti
        $asset->update(['condition_status' => $asset->dynamic_status]);
        $property->recalculateHealthScore();

        return redirect()->route('dashboard', ['property_id' => $property->id])
            ->with('success', "Aset '{$asset->asset_name}' berhasil ditambahkan ke Paspor Rumah Digital!");
    }

    /**
     * Hapus aset dari daftar pantauan
     */
    public function destroy(HomeAsset $asset)
    {
        $property = $asset->property;
        if ($property->user_id !== Auth::id()) {
            abort(403);
        }

        $asset->delete();
        $property->recalculateHealthScore();

        return redirect()->route('dashboard', ['property_id' => $property->id])
            ->with('success', 'Aset berhasil dihapus dari Paspor Rumah.');
    }
}