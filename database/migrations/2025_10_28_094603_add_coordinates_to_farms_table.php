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
        Schema::table('farms', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable()->after('location');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->decimal('area', 10, 2)->nullable()->after('longitude'); // Area in hectares
            $table->string('region')->nullable()->after('location'); // Region name
            $table->string('certification_type')->nullable()->after('certification'); // Alias for certification
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('farms', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'area', 'region', 'certification_type']);
        });
    }
};
