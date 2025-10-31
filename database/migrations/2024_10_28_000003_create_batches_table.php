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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->string('batch_number')->unique(); // Batch 001, 002, etc
            $table->decimal('quantity', 10, 2)->nullable(); // Jumlah (ton)
            $table->date('harvest_date')->nullable();
            $table->enum('status', ['pending', 'verified', 'shipped', 'delivered'])->default('pending');
            $table->string('qr_code_path')->nullable(); // Path to QR code image
            $table->text('qr_code_data')->nullable(); // QR code data
            $table->timestamp('qr_generated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
