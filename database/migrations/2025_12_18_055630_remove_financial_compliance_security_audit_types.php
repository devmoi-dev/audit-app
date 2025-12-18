<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Remove the three audit types from MySQL ENUM
            DB::statement("ALTER TABLE audits MODIFY COLUMN audit_type ENUM('language_and_edit', 'procedure', 'data_and_information')");
        }
        // SQLite doesn't enforce ENUM types, so no migration needed
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Add back the three audit types to MySQL ENUM
            DB::statement("ALTER TABLE audits MODIFY COLUMN audit_type ENUM('language_and_edit', 'procedure', 'data_and_information', 'financial', 'compliance', 'security')");
        }
        // SQLite doesn't enforce ENUM types, so no migration needed
    }
};
