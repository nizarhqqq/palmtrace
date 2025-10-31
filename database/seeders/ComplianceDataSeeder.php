<?php

namespace Database\Seeders;

use App\Models\ComplianceData;
use Illuminate\Database\Seeder;

class ComplianceDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $complianceData = [
            [
                'farm_id' => 1,
                'region' => 'Sumatera',
                'compliance_percentage' => 77.00,
                'is_green_area' => true,
                'notes' => 'Area aman, tidak ada potensi deforestasi',
                'assessment_date' => '2024-10-01',
            ],
            [
                'farm_id' => 2,
                'region' => 'Kalimantan',
                'compliance_percentage' => 65.00,
                'is_green_area' => false,
                'notes' => 'Area dengan potensi deforestasi, perlu monitoring',
                'assessment_date' => '2024-10-01',
            ],
            [
                'farm_id' => 3,
                'region' => 'Riau',
                'compliance_percentage' => 85.00,
                'is_green_area' => true,
                'notes' => 'Area aman dengan sertifikasi lengkap',
                'assessment_date' => '2024-10-01',
            ],
        ];

        foreach ($complianceData as $data) {
            ComplianceData::create($data);
        }
    }
}
