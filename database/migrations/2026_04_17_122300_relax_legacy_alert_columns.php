<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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

        // Legacy columns from previous schema must not block new inserts.
        if (Schema::hasColumn('alerts', 'scenario')) {
            DB::statement("ALTER TABLE alerts MODIFY scenario VARCHAR(20) NULL DEFAULT 'S4'");
        }

        if (Schema::hasColumn('alerts', 'risk')) {
            DB::statement("ALTER TABLE alerts MODIFY risk VARCHAR(20) NULL DEFAULT 'red'");
        }

        if (Schema::hasColumn('alerts', 'severity')) {
            DB::statement("ALTER TABLE alerts MODIFY severity VARCHAR(20) NULL DEFAULT 'critical'");
        }

        if (Schema::hasColumn('alerts', 'title')) {
            DB::statement("ALTER TABLE alerts MODIFY title VARCHAR(255) NULL DEFAULT 'Critical alert'");
        }

        if (Schema::hasColumn('alerts', 'is_resolved')) {
            DB::statement("ALTER TABLE alerts MODIFY is_resolved TINYINT(1) NOT NULL DEFAULT 0");
        }

        if (Schema::hasColumn('alerts', 'alerted_at')) {
            DB::statement("ALTER TABLE alerts MODIFY alerted_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep compatibility migration non-destructive.
    }
};
