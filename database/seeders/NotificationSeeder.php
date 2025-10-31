<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notifications = [
            [
                'user_id' => 2, // Budi
                'type' => 'info',
                'title' => 'Update EUDR 2025',
                'message' => 'The new EU industry regulation is in effect from 19 December 2024',
                'icon' => '!',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'user_id' => 2, // Budi
                'type' => 'error',
                'title' => 'Dokumen tidak valid',
                'message' => 'Dokumen CoA untuk Batch 001 gagal verifikasi',
                'icon' => '×',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'user_id' => 2, // Budi
                'type' => 'success',
                'title' => 'Batch #009 diverifikasi',
                'message' => 'Batch #009 telah berhasil diverifikasi dan siap untuk ekspor',
                'icon' => '✓',
                'is_read' => true,
                'read_at' => now()->subHours(1),
                'created_at' => now()->subHours(5),
            ],
            [
                'user_id' => 2, // Budi
                'type' => 'info',
                'title' => 'Pesan Sistem',
                'message' => 'System message & support',
                'icon' => '💬',
                'is_read' => false,
                'created_at' => now()->subDays(1),
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
