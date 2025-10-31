<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'document_type',
        'document_name',
        'file_path',
        'file_type',
        'file_size',
        'validation_status',
        'ai_validation_progress',
        'validation_notes',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'validated_at' => 'datetime',
            'ai_validation_progress' => 'integer',
            'file_size' => 'integer',
        ];
    }

    /**
     * Get the batch that owns the document.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
