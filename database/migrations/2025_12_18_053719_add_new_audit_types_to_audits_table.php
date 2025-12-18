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
            DB::statement("ALTER TABLE audits MODIFY COLUMN audit_type ENUM('language_and_edit', 'procedure', 'data_and_information', 'financial', 'compliance', 'security')");
        }
        // SQLite doesn't enforce ENUM types, so no migration needed
        // PostgreSQL would use a different approach with custom types
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE audits MODIFY COLUMN audit_type ENUM('language_and_edit', 'procedure', 'data_and_information')");
        }
        // SQLite doesn't enforce ENUM types, so no migration needed
    }
};
