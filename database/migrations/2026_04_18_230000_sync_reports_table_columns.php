<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align existing `reports` tables with the application schema (e.g. DBs
     * created before columns were added to the original migration).
     */
    public function up(): void
    {
        if (! Schema::hasTable('reports')) {
            return;
        }

        if (! Schema::hasColumn('reports', 'title')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('title')->nullable()->after('id');
            });
        }

        if (! Schema::hasColumn('reports', 'description')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->text('description')->nullable()->after('title');
            });
        }

        if (! Schema::hasColumn('reports', 'report_date')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->date('report_date')->nullable()->after('description');
            });
        }

        if (! Schema::hasColumn('reports', 'file_path')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('file_path')->nullable()->after('report_date');
            });
        }

        if (! Schema::hasColumn('reports', 'excel_path')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('excel_path')->nullable()->after('file_path');
            });
        }
    }

    public function down(): void
    {
        // Intentionally empty: cannot safely drop columns that may pre-date this migration.
    }
};
