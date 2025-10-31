<?php

namespace Database\Seeders;

use App\Models\Farm;
use Illuminate\Database\Seeder;

class FarmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $farms = [
            [
                'user_id' => 2, // Budi
                'name' => 'Kebun Sawit Riau 1',
                'location' => 'Riau',
                'region' => 'Riau',
                'gps_coordinates' => '0.5333,101.4500',
                'latitude' => 0.5333,
                'longitude' => 101.4500,
                'area' => 150.5,
                'seed_type' => 'Tenera',
                'certification' => 'ISPO',
                'certification_type' => 'ISPO',
                'planting_date' => '2020-01-15',
                'harvest_date' => '2024-06-20',
                'status' => 'verified',
                'notes' => 'Kebun dengan sertifikasi ISPO di Riau',
            ],
            [
                'user_id' => 2, // Budi
                'name' => 'Kebun Sawit Kalimantan 1',
                'location' => 'Kalimantan Tengah',
                'region' => 'Kalimantan',
                'gps_coordinates' => '-1.6815,113.3824',
                'latitude' => -1.6815,
                'longitude' => 113.3824,
                'area' => 200.0,
                'seed_type' => 'Dura',
                'certification' => 'Both',
                'certification_type' => 'Both',
                'planting_date' => '2019-03-10',
                'harvest_date' => '2024-08-15',
                'status' => 'verified',
                'notes' => 'Kebun dengan sertifikasi ISPO dan RSPO',
            ],
            [
                'user_id' => 2, // Budi
                'name' => 'Kebun Sawit Sumatera Utara',
                'location' => 'Sumatera Utara',
                'region' => 'Sumatera',
                'gps_coordinates' => '2.1154,99.5451',
                'latitude' => 2.1154,
                'longitude' => 99.5451,
                'area' => 175.3,
                'seed_type' => 'Tenera',
                'certification' => 'RSPO',
                'certification_type' => 'RSPO',
                'planting_date' => '2018-05-20',
                'harvest_date' => '2024-07-10',
                'status' => 'verified',
                'notes' => 'Kebun dengan sertifikasi RSPO',
            ],
            [
                'user_id' => 3, // Siti
                'name' => 'Kebun Sawit Jambi 1',
                'location' => 'Jambi',
                'region' => 'Jambi',
                'gps_coordinates' => '-1.6101,103.6131',
                'latitude' => -1.6101,
                'longitude' => 103.6131,
                'area' => 120.0,
                'seed_type' => 'Tenera',
                'certification' => 'None',
                'certification_type' => 'None',
                'planting_date' => '2021-02-15',
                'harvest_date' => null,
                'status' => 'pending',
                'notes' => 'Kebun baru, belum tersertifikasi',
            ],
            [
                'user_id' => 3, // Siti
                'name' => 'Kebun Sawit Riau 2',
                'location' => 'Riau',
                'region' => 'Riau',
                'gps_coordinates' => '0.2933,101.7068',
                'latitude' => 0.2933,
                'longitude' => 101.7068,
                'area' => 95.5,
                'seed_type' => 'Dura',
                'certification' => 'ISPO',
                'certification_type' => 'ISPO',
                'planting_date' => '2019-08-10',
                'harvest_date' => '2024-05-20',
                'status' => 'verified',
                'notes' => 'Kebun sertifikasi ISPO',
            ],
        ];

        foreach ($farms as $farm) {
            Farm::create($farm);
        }
    }
}
