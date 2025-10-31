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
        Schema::create('compliance_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->string('region'); // Sumatera, Kalimantan, etc
            $table->decimal('compliance_percentage', 5, 2)->default(0); // 0-100
            $table->boolean('is_green_area')->default(true); // Green area (aman) or Red area (potensi deforestasi)
            $table->text('notes')->nullable();
            $table->date('assessment_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compliance_data');
    }
};
