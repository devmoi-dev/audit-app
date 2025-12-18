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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->string('audit_number')->unique();
            $table->string('department');
            $table->string('auditor_name');
            $table->date('audit_date');
            $table->enum('audit_type', ['language_and_edit', 'procedure', 'data_and_information']);
            $table->text('findings');
            $table->text('recommendations')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'closed'])->default('pending');
            $table->string('severity')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
