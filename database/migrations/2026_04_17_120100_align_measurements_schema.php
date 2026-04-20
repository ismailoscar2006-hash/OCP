<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('measurements')) {
            return;
        }

        // Handle old schema names from previous DB versions.
        if (Schema::hasColumn('measurements', 'emission_value') && ! Schema::hasColumn('measurements', 'value')) {
            DB::statement('ALTER TABLE measurements CHANGE emission_value value DECIMAL(10,2) NOT NULL');
        }

        if (Schema::hasColumn('measurements', 'recorded_at') && ! Schema::hasColumn('measurements', 'measured_at')) {
            DB::statement('ALTER TABLE measurements CHANGE recorded_at measured_at DATETIME NOT NULL');
        }

        if (! Schema::hasColumn('measurements', 'value')) {
            Schema::table('measurements', function (Blueprint $table) {
                $table->decimal('value', 10, 2)->default(0)->after('pollutant_id');
            });
        }

        if (! Schema::hasColumn('measurements', 'measured_at')) {
            Schema::table('measurements', function (Blueprint $table) {
                $table->dateTime('measured_at')->nullable()->after('value');
            });

            DB::statement('UPDATE measurements SET measured_at = COALESCE(created_at, NOW()) WHERE measured_at IS NULL');
            DB::statement('ALTER TABLE measurements MODIFY measured_at DATETIME NOT NULL');
        }

        // Ensure expected index exists for dashboard queries.
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            $indexExists = DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', 'measurements')
                ->where('index_name', 'idx_measurements_station_pollutant_measured_at')
                ->exists();

            if (! $indexExists) {
                DB::statement('CREATE INDEX idx_measurements_station_pollutant_measured_at ON measurements (station_id, pollutant_id, measured_at)');
            }
        } elseif ($driver === 'sqlite') {
            DB::statement('CREATE INDEX IF NOT EXISTS idx_measurements_station_pollutant_measured_at ON measurements (station_id, pollutant_id, measured_at)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep as non-destructive migration for legacy environments.
    }
};
