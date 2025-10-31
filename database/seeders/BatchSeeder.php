<?php

namespace Database\Seeders;

use App\Models\Batch;
use Illuminate\Database\Seeder;

class BatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $batches = [
            [
                'farm_id' => 1,
                'batch_number' => 'Batch 001',
                'quantity' => 25.50,
                'harvest_date' => '2024-06-20',
                'status' => 'verified',
                'qr_code_data' => 'Batch: Batch 001 | Verified by PalmTrace',
            ],
            [
                'farm_id' => 1,
                'batch_number' => 'Batch 002',
                'quantity' => 30.00,
                'harvest_date' => '2024-07-15',
                'status' => 'verified',
                'qr_code_data' => 'Batch: Batch 002 | Verified by PalmTrace',
            ],
            [
                'farm_id' => 1,
                'batch_number' => 'Batch 003',
                'quantity' => 28.75,
                'harvest_date' => '2024-08-10',
                'status' => 'pending',
            ],
            [
                'farm_id' => 1,
                'batch_number' => 'Batch 004',
                'quantity' => 32.00,
                'harvest_date' => '2024-09-05',
                'status' => 'pending',
            ],
            [
                'farm_id' => 2,
                'batch_number' => 'Batch 005',
                'quantity' => 22.50,
                'harvest_date' => '2024-08-15',
                'status' => 'pending',
            ],
            [
                'farm_id' => 3,
                'batch_number' => 'Batch 006',
                'quantity' => 35.00,
                'harvest_date' => '2024-07-10',
                'status' => 'verified',
                'qr_code_data' => 'Batch: Batch 006 | Verified by PalmTrace',
            ],
        ];

        foreach ($batches as $batch) {
            Batch::create($batch);
        }
    }
}
