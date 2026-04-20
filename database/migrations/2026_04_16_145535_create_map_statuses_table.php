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
        Schema::create('map_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('color', 20)->default('blue');
            $table->string('status', 20)->default('no_data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_status');
    }
};
