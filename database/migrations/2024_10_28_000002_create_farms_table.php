<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('farms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama Kebun
            $table->string('location'); // Lokasi (Sumatera, Kalimantan, etc)
            $table->string('gps_coordinates'); // Koordinat GPS
            $table->string('seed_type')->nullable(); // Jenis bibit
            $table->enum('certification', ['ISPO', 'RSPO', 'Both', 'None'])->default('None'); // Sertifikasi
            $table->date('planting_date')->nullable(); // Tanggal tanam
            $table->date('harvest_date')->nullable(); // Tanggal panen
            $table->enum('status', ['verified', 'pending', 'rejected'])->default('pending'); // Status verifikasi
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
