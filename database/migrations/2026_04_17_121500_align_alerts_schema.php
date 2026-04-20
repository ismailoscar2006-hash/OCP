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
        if (! Schema::hasTable('alerts')) {
            return;
        }

        Schema::table('alerts', function (Blueprint $table) {
            if (! Schema::hasColumn('alerts', 'zone_id')) {
                $table->foreignId('zone_id')->nullable()->after('id')->constrained('zones')->nullOnDelete();
            }

            if (! Schema::hasColumn('alerts', 'level')) {
                $table->string('level', 20)->nullable()->after('zone_id');
            }

            if (! Schema::hasColumn('alerts', 'status')) {
                $table->string('status', 20)->nullable()->after('level');
            }
        });

        // Backfill level/status from legacy columns.
        if (Schema::hasColumn('alerts', 'severity')) {
            DB::statement("UPDATE alerts SET level = COALESCE(level, severity)");
        } elseif (Schema::hasColumn('alerts', 'risk')) {
            DB::statement("UPDATE alerts SET level = COALESCE(level, risk)");
        }

        if (Schema::hasColumn('alerts', 'is_resolved')) {
            DB::statement("UPDATE alerts SET status = COALESCE(status, CASE WHEN is_resolved = 1 THEN 'resolved' ELSE 'active' END)");
        } else {
            DB::statement("UPDATE alerts SET status = COALESCE(status, 'active')");
        }

        // Try to derive zone_id from linked measurement -> station.
        if (Schema::hasColumn('alerts', 'measurement_id')) {
            DB::statement('
                UPDATE alerts a
                JOIN measurements m ON m.id = a.measurement_id
                JOIN stations s ON s.id = m.station_id
                SET a.zone_id = COALESCE(a.zone_id, s.zone_id)
                WHERE a.zone_id IS NULL
            ');
        }

        DB::statement("UPDATE alerts SET level = COALESCE(level, 'critical') WHERE level IS NULL");
        DB::statement("UPDATE alerts SET status = COALESCE(status, 'active') WHERE status IS NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive compatibility migration.
    }
};
