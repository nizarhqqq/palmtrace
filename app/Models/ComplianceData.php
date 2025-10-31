<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplianceData extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'region',
        'compliance_percentage',
        'is_green_area',
        'notes',
        'assessment_date',
    ];

    protected function casts(): array
    {
        return [
            'assessment_date' => 'date',
            'compliance_percentage' => 'decimal:2',
            'is_green_area' => 'boolean',
        ];
    }

    /**
     * Get the farm that owns the compliance data.
     */
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}
