<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'passport_code',
        'name',
        'property_type',
        'address',
        'city',
        'building_area',
        'built_year',
        'health_score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assets()
    {
        return $this->hasMany(HomeAsset::class);
    }

    // Hitung ulang skor kesehatan rumah berdasarkan kondisi seluruh aset
    public function recalculateHealthScore(): void
    {
        $assets = $this->assets()->get();
        if ($assets->isEmpty()) {
            $this->update(['health_score' => 100]);
            return;
        }

        $totalPoints = 0;
        foreach ($assets as $asset) {
            if ($asset->condition_status === 'Prima') {
                $totalPoints += 100;
            } elseif ($asset->condition_status === 'Perlu Perhatian') {
                $totalPoints += 65;
            } else {
                $totalPoints += 30; // Jatuh Tempo
            }
        }

        $score = (int) round($totalPoints / $assets->count());
        $this->update(['health_score' => $score]);
    }
}