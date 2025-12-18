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
        Schema::create('audit_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained()->onDelete('cascade');
            $table->enum('item_type', [
                'case_number',
                'email',
                'phone',
                'url',
                'establishment_number',
                'account_name'
            ]);
            $table->string('item_value');
            $table->boolean('is_correct')->default(false);
            $table->text('auditor_notes')->nullable();
            $table->text('correction_recommendation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_items');
    }
};
