<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Technician;
use App\Services\ServiceTariffService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $properties = Property::where('user_id', $user->id)->get();

        $activeProperty = $request->has('property_id')
            ? $properties->where('id', $request->property_id)->first()
            : $properties->first();

        if (!$activeProperty) {
            return view('dashboard.empty');
        }

        $assets = $activeProperty->assets()->with(['catalog', 'maintenanceLogs.technician'])->get();

        foreach ($assets as $asset) {
            $dynamicStatus = $asset->dynamic_status;
            if ($asset->condition_status !== $dynamicStatus) {
                $asset->update(['condition_status' => $dynamicStatus]);
            }
        }

        $activeProperty->recalculateHealthScore();
        $activeProperty->refresh();

        $urgentAssets = $assets->filter(fn($item) => in_array($item->condition_status, ['Jatuh Tempo', 'Perlu Perhatian']));

        $allLogs = $activeProperty->assets()
            ->with(['maintenanceLogs.technician', 'maintenanceLogs.asset'])
            ->get()
            ->pluck('maintenanceLogs')
            ->flatten()
            ->sortByDesc('service_date');

        $totalPropertyCost = $allLogs->sum('cost');
        $recentLogs = $allLogs->take(6);

        $technicians = Technician::where('is_verified', true)->orderByDesc('rating')->get();
        $standardPackages = ServiceTariffService::getStandardPackages();

        return view('dashboard.index', compact(
            'properties',
            'activeProperty',
            'assets',
            'urgentAssets',
            'recentLogs',
            'totalPropertyCost',
            'technicians',
            'standardPackages'
        ));
    }

    public function storeProperty(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'property_type' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'building_area' => 'nullable|integer|min:10',
            'built_year' => 'nullable|integer|min:1970|max:' . date('Y'),
        ]);

        $randomCode = 'RC-BTM-' . date('Y') . '-' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);

        $property = Property::create([
            'user_id' => Auth::id(),
            'passport_code' => $randomCode,
            'name' => $validated['name'],
            'property_type' => $validated['property_type'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'building_area' => $validated['building_area'] ?? null,
            'built_year' => $validated['built_year'] ?? null,
            'health_score' => 100,
        ]);

        return redirect()->route('dashboard', ['property_id' => $property->id])
            ->with('success', "Paspor Rumah Digital baru berhasil diterbitkan ({$property->passport_code}).");
    }
}