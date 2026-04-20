<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Older installs may have a `thresholds` table without `pollutant_id`,
     * which breaks Eloquent relations (`where thresholds.pollutant_id in (...)`).
     */
    public function up(): void
    {
        if (! Schema::hasTable('thresholds') || Schema::hasColumn('thresholds', 'pollutant_id')) {
            return;
        }

        Schema::table('thresholds', function (Blueprint $table) {
            $table->foreignId('pollutant_id')
                ->nullable()
                ->after('id')
                ->constrained('pollutants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('thresholds') || ! Schema::hasColumn('thresholds', 'pollutant_id')) {
            return;
        }

        Schema::table('thresholds', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pollutant_id');
        });
    }
};
