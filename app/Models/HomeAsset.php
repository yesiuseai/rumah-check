<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'appliance_catalog_id',
        'serial_code_input',
        'asset_name',
        'category',
        'brand_model',
        'room_location',
        'installation_date',
        'last_service_date',
        'next_service_date',
        'service_interval_months',
        'condition_status',
        'technical_specs_json',
    ];

    protected $casts = [
        'installation_date' => 'date',
        'last_service_date' => 'date',
        'next_service_date' => 'date',
        'technical_specs_json' => 'array',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function catalog()
    {
        return $this->belongsTo(ApplianceCatalog::class, 'appliance_catalog_id');
    }

    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class)->orderByDesc('service_date');
    }

    // Evaluasi status kondisi secara dinamis berdasarkan tanggal hari ini
    public function getDynamicStatusAttribute(): string
    {
        if (!$this->next_service_date) {
            return $this->condition_status;
        }

        $today = Carbon::today();
        $daysLeft = $today->diffInDays($this->next_service_date, false);

        if ($daysLeft < 0) {
            return 'Jatuh Tempo';
        } elseif ($daysLeft <= 14) {
            return 'Perlu Perhatian';
        }

        return 'Prima';
    }
}