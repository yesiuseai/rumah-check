<?php

namespace App\Http\Controllers;

use App\Models\HomeAsset;
use App\Models\MaintenanceLog;
use App\Services\ServiceTariffService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'home_asset_id' => 'required|exists:home_assets,id',
            'record_mode' => 'required|in:booking_verified,owner_manual',
            'service_date' => 'required|date',
            // Khusus mode booking_verified:
            'technician_id' => 'required_if:record_mode,booking_verified|nullable|exists:technicians,id',
            'package_code' => 'required_if:record_mode,booking_verified|nullable|string',
            'owner_notes' => 'nullable|string|max:1000',
            // Khusus mode owner_manual:
            'manual_service_type' => 'required_if:record_mode,owner_manual|nullable|string|max:100',
            'manual_work_description' => 'required_if:record_mode,owner_manual|nullable|string|max:1000',
            'manual_cost' => 'required_if:record_mode,owner_manual|nullable|numeric|min:0',
        ]);

        $asset = HomeAsset::with('property')->findOrFail($validated['home_asset_id']);

        if ($asset->property->user_id !== Auth::id()) {
            abort(403);
        }

        $ticketNumber = 'SRV-' . date('Y') . '-' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $serviceDate = Carbon::parse($validated['service_date']);

        // MODE 1: BOOKING TEKNISI TERVERIFIKASI (TARIF JASA BAKU TERKUNCI SISTEM)
        if ($validated['record_mode'] === 'booking_verified') {
            $package = ServiceTariffService::findPackage($validated['package_code']);
            $lockedBaseFee = (float) $package['base_fee'];

            MaintenanceLog::create([
                'home_asset_id' => $asset->id,
                'technician_id' => $validated['technician_id'],
                'ticket_number' => $ticketNumber,
                'service_date' => $serviceDate,
                'service_type' => $package['name'],
                'entry_source' => 'technician_verified',
                'work_description' => $validated['owner_notes']
                    ? "Keluhan/Catatan Pemilik: {$validated['owner_notes']}"
                    : $package['default_desc'],
                'parts_replaced' => 'Menunggu pemeriksaan teknisi',
                'cost' => $lockedBaseFee,
                'cost_breakdown' => [
                    'package_code' => $package['code'],
                    'service_fee' => $lockedBaseFee,
                    'parts_subtotal' => 0,
                    'discount' => 0,
                    'grand_total' => $lockedBaseFee,
                    'items' => [],
                ],
                'warranty_valid_until' => null,
                'status' => 'Dijadwalkan',
                'approval_status' => 'pending_technician',
            ]);

            return redirect()->route('dashboard', ['property_id' => $asset->property_id])
                ->with('success', "Pesanan Teknisi Terverifikasi ({$ticketNumber}) berhasil dibuat dengan tarif baku Rp " . number_format($lockedBaseFee, 0, ',', '.') . ". Menunggu pengerjaan & pengesahan teknisi.");
        }

        // MODE 2: CATATAN MANDIRI PEMILIK RUMAH (ARSIP PRIBADI, NON-GARANSI)
        $manualCost = (float) ($validated['manual_cost'] ?? 0);

        MaintenanceLog::create([
            'home_asset_id' => $asset->id,
            'technician_id' => null,
            'ticket_number' => $ticketNumber,
            'service_date' => $serviceDate,
            'service_type' => $validated['manual_service_type'],
            'entry_source' => 'owner_manual',
            'work_description' => $validated['manual_work_description'],
            'parts_replaced' => 'Dicatat mandiri oleh pemilik rumah',
            'cost' => $manualCost,
            'cost_breakdown' => [
                'service_fee' => $manualCost,
                'parts_subtotal' => 0,
                'discount' => 0,
                'grand_total' => $manualCost,
                'items' => [],
            ],
            'warranty_valid_until' => null,
            'status' => 'Selesai & Terverifikasi',
            'approval_status' => 'self_recorded',
        ]);

        // Perbarui tanggal pengingat jadwal berikutnya untuk pemilik rumah
        $nextServiceDate = $serviceDate->copy()->addMonths((int) $asset->service_interval_months);
        $asset->update([
            'last_service_date' => $serviceDate,
            'next_service_date' => $nextServiceDate,
            'condition_status' => 'Prima',
        ]);

        $asset->update(['condition_status' => $asset->dynamic_status]);
        $asset->property->recalculateHealthScore();

        return redirect()->route('dashboard', ['property_id' => $asset->property_id])
            ->with('success', "Catatan mandiri ({$ticketNumber}) disimpan ke arsip pribadi (ditandai Non-Garansi pada Paspor Rumah).");
    }
}