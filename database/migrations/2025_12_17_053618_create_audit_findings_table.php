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
        Schema::create('audit_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained()->onDelete('cascade');
            $table->enum('finding_type', [
                'data_review',
                'language_editing',
                'procedural'
            ]);
            $table->string('finding_category')->nullable();
            $table->text('description');
            $table->enum('status', [
                'not_mentioned',
                'not_updated',
                'not_added',
                'not_clarified',
                'not_available',
                'recommendation',
                'approved'
            ])->nullable();
            $table->text('correction_suggestion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_findings');
    }
};
