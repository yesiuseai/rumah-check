<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PassportController extends Controller
{
    public function show(string $passportCode)
    {
        $property = Property::where('passport_code', strtoupper($passportCode))
            ->with([
                'user',
                'assets.catalog',
                'assets.maintenanceLogs.technician'
            ])
            ->firstOrFail();

        $totalMaintenanceCost = $property->assets
            ->pluck('maintenanceLogs')
            ->flatten()
            ->sum('cost');

        $totalVerifiedServices = $property->assets
            ->pluck('maintenanceLogs')
            ->flatten()
            ->count();

        return view('passport.certificate', compact(
            'property',
            'totalMaintenanceCost',
            'totalVerifiedServices'
        ));
    }

    // Pencarian Paspor Rumah dari halaman depan (Landing Page)
    public function verifySearch(Request $request)
    {
        $request->validate([
            'passport_code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($request->passport_code));
        $exists = Property::where('passport_code', $code)->exists();

        if (!$exists) {
            return back()->withErrors([
                'passport_code' => "Kode Paspor Rumah '{$code}' tidak ditemukan dalam registri RumahCheck."
            ])->withInput();
        }

        return redirect()->route('passport.show', ['passportCode' => $code]);
    }
}