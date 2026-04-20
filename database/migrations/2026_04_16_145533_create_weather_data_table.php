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
        Schema::create('weather_data', function (Blueprint $table) {
            $table->id();
            $table->string('wind_direction', 30);
            $table->decimal('wind_speed', 8, 2);
            $table->decimal('pressure', 8, 2);
            $table->decimal('temperature', 8, 2);
            $table->dateTime('recorded_at');
            $table->timestamps();
            $table->index(['recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_data');
    }
};
