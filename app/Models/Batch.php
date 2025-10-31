<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'batch_number',
        'quantity',
        'harvest_date',
        'status',
        'qr_code_path',
        'qr_code_data',
        'qr_generated_at',
    ];

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'qr_generated_at' => 'datetime',
            'quantity' => 'decimal:2',
        ];
    }

    /**
     * Get the farm that owns the batch.
     */
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    /**
     * Get the documents for the batch.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
