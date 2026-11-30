<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_asset_id',
        'technician_id',
        'ticket_number',
        'service_date',
        'service_type',
        'entry_source',
        'work_description',
        'parts_replaced',
        'cost',
        'cost_breakdown',
        'warranty_valid_until',
        'status',
        'approval_status',
    ];

    protected $casts = [
        'service_date' => 'date',
        'warranty_valid_until' => 'date',
        'cost' => 'decimal:2',
        'cost_breakdown' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(HomeAsset::class, 'home_asset_id');
    }

    public function technician()
    {
        return $this->belongsTo(Technician::class);
    }

    public function getIsWarrantyActiveAttribute(): bool
    {
        return $this->entry_source === 'technician_verified'
            && $this->approval_status === 'verified'
            && $this->warranty_valid_until
            && Carbon::today()->lte($this->warranty_valid_until);
    }
}