<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            // Batch 001 documents
            [
                'batch_id' => 1,
                'document_type' => 'CoO',
                'document_name' => 'Certificate of Origin - Batch 001',
                'file_path' => 'documents/coo_batch001.pdf',
                'file_type' => 'pdf',
                'file_size' => 245678,
                'validation_status' => 'valid',
                'ai_validation_progress' => 100,
                'validated_at' => now(),
            ],
            [
                'batch_id' => 1,
                'document_type' => 'CoA',
                'document_name' => 'Certificate of Analysis - Batch 001',
                'file_path' => 'documents/coa_batch001.pdf',
                'file_type' => 'pdf',
                'file_size' => 189234,
                'validation_status' => 'rejected',
                'ai_validation_progress' => 100,
                'validation_notes' => 'Dokumen tidak sesuai standar',
                'validated_at' => now(),
            ],
            [
                'batch_id' => 1,
                'document_type' => 'Bill of Lading',
                'document_name' => 'Bill of Lading - Batch 001',
                'file_path' => 'documents/bol_batch001.pdf',
                'file_type' => 'pdf',
                'file_size' => 156789,
                'validation_status' => 'pending',
                'ai_validation_progress' => 45,
            ],
            // Batch 002 documents
            [
                'batch_id' => 2,
                'document_type' => 'CoO',
                'document_name' => 'Certificate of Origin - Batch 002',
                'file_path' => 'documents/coo_batch002.pdf',
                'file_type' => 'pdf',
                'file_size' => 234567,
                'validation_status' => 'valid',
                'ai_validation_progress' => 100,
                'validated_at' => now(),
            ],
            [
                'batch_id' => 2,
                'document_type' => 'CoA',
                'document_name' => 'Certificate of Analysis - Batch 002',
                'file_path' => 'documents/coa_batch002.pdf',
                'file_type' => 'pdf',
                'file_size' => 198765,
                'validation_status' => 'valid',
                'ai_validation_progress' => 100,
                'validated_at' => now(),
            ],
        ];

        foreach ($documents as $document) {
            Document::create($document);
        }
    }
}
