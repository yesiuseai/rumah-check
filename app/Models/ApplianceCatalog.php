<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplianceCatalog extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial_code',
        'brand',
        'category',
        'product_name',
        'capacity_spec',
        'power_watt',
        'refrigerant_or_type',
        'recommended_interval_months',
        'maintenance_standard_note',
        'is_verified',
        'source',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function homeAssets()
    {
        return $this->hasMany(HomeAsset::class);
    }
}