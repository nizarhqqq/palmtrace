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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            $table->enum('document_type', ['CoO', 'CoA', 'Bill of Lading', 'Other']); // Certificate of Origin, Certificate of Analysis
            $table->string('document_name');
            $table->string('file_path');
            $table->string('file_type')->nullable(); // pdf, jpg, etc
            $table->integer('file_size')->nullable(); // in bytes
            $table->enum('validation_status', ['pending', 'valid', 'rejected'])->default('pending');
            $table->integer('ai_validation_progress')->default(0); // 0-100
            $table->text('validation_notes')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
