<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'location',
        'region',
        'gps_coordinates',
        'latitude',
        'longitude',
        'area',
        'seed_type',
        'certification',
        'certification_type',
        'planting_date',
        'harvest_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'harvest_date' => 'date',
        ];
    }

    /**
     * Get the user that owns the farm.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the batches for the farm.
     */
    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    /**
     * Get the compliance data for the farm.
     */
    public function complianceData()
    {
        return $this->hasMany(ComplianceData::class);
    }
}
