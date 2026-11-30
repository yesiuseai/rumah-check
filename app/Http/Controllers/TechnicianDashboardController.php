<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Services\ServiceTariffService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechnicianDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $technician = $user->technicianProfile;

        if (!$technician) {
            abort(403, 'Profil teknisi tidak terhubung dengan akun ini.');
        }

        // Tiket panggilan servis yang menunggu pengerjaan/verifikasi teknisi ini
        $pendingJobs = MaintenanceLog::where('technician_id', $technician->id)
            ->where('approval_status', 'pending_technician')
            ->with(['asset.property.user'])
            ->orderBy('service_date')
            ->get();

        // Riwayat pekerjaan yang sudah diselesaikan & diverifikasi oleh teknisi ini
        $completedJobs = MaintenanceLog::where('technician_id', $technician->id)
            ->where('approval_status', 'verified')
            ->with(['asset.property'])
            ->orderByDesc('service_date')
            ->get();

        $totalEarnings = $completedJobs->sum('cost');

        return view('technician.dashboard', compact(
            'technician',
            'pendingJobs',
            'completedJobs',
            'totalEarnings'
        ));
    }

    /**
     * Teknisi menyelesaikan pekerjaan, menginput suku cadang riil, & mengaktifkan Garansi 30 Hari
     */
    public function completeJob(Request $request, MaintenanceLog $log)
    {
        $technician = Auth::user()->technicianProfile;

        if (!$technician || $log->technician_id !== $technician->id) {
            abort(403, 'Anda tidak memiliki akses pada tiket servis ini.');
        }

        $validated = $request->validate([
            'actual_service_date' => 'required|date',
            'work_description' => 'required|string|max:1000',
            'discount' => 'nullable|numeric|min:0',
            'parts' => 'nullable|array',
            'parts.*.name' => 'nullable|string|max:150',
            'parts.*.qty' => 'nullable|integer|min:1',
            'parts.*.price' => 'nullable|numeric|min:0',
        ]);

        // Ambil tarif jasa baku yang sudah dikunci sistem saat tiket dibuat (tidak bisa diubah sepihak)
        $lockedServiceFee = (float) ($log->cost_breakdown['service_fee'] ?? ServiceTariffService::findPackage('GEN_INSPECTION')['base_fee']);
        $discount = (float) ($validated['discount'] ?? 0);

        $partsSubtotal = 0;
        $cleanParts = [];
        $partsSummaryList = [];

        if (!empty($validated['parts'])) {
            foreach ($validated['parts'] as $part) {
                $partName = trim($part['name'] ?? '');
                if ($partName !== '') {
                    $qty = max(1, (int) ($part['qty'] ?? 1));
                    $unitPrice = max(0, (float) ($part['price'] ?? 0));
                    $lineTotal = $qty * $unitPrice;

                    $partsSubtotal += $lineTotal;
                    $cleanParts[] = [
                        'name' => $partName,
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $lineTotal,
                    ];
                    $partsSummaryList[] = "{$partName} ({$qty}x @ Rp " . number_format($unitPrice, 0, ',', '.') . ")";
                }
            }
        }

        $grandTotal = max(0, ($lockedServiceFee + $partsSubtotal) - $discount);
        $serviceDate = Carbon::parse($validated['actual_service_date']);
        $warrantyUntil = $serviceDate->copy()->addDays(30);

        $log->update([
            'service_date' => $serviceDate,
            'entry_source' => 'technician_verified',
            'work_description' => $validated['work_description'],
            'parts_replaced' => !empty($partsSummaryList) ? implode(', ', $partsSummaryList) : 'Tidak ada penggantian suku cadang',
            'cost' => $grandTotal,
            'cost_breakdown' => [
                'package_code' => $log->cost_breakdown['package_code'] ?? 'STANDARD',
                'service_fee' => $lockedServiceFee,
                'parts_subtotal' => $partsSubtotal,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'items' => $cleanParts,
            ],
            'warranty_valid_until' => $warrantyUntil,
            'status' => 'Selesai & Terverifikasi',
            'approval_status' => 'verified',
        ]);

        // Perbarui status aset rumah menjadi Prima & hitung ulang skor kesehatan properti
        $asset = $log->asset;
        $nextServiceDate = $serviceDate->copy()->addMonths((int) $asset->service_interval_months);

        $asset->update([
            'last_service_date' => $serviceDate,
            'next_service_date' => $nextServiceDate,
            'condition_status' => 'Prima',
        ]);

        $asset->update(['condition_status' => $asset->dynamic_status]);
        $asset->property->recalculateHealthScore();

        // Tambah statistik pekerjaan selesai teknisi
        $technician->increment('completed_jobs');

        return redirect()->route('technician.dashboard')
            ->with('success', "Tiket {$log->ticket_number} selesai diverifikasi! Garansi 30 hari aktif & Paspor Rumah pelanggan telah diperbarui.");
    }
}