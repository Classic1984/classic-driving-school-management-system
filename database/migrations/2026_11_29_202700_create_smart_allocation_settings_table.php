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
        Schema::create('smart_allocation_settings', function (Blueprint $table) {
            $table->id();
            // Each row is a complete, immutable snapshot of all four
            // percentages at once - a Director "changing the percentages"
            // means inserting a new row, never editing one, so a payment
            // allocated under an older split is never silently
            // recalculated when the split later changes.
            $table->decimal('operating_percentage', 5, 2);
            $table->decimal('savings_percentage', 5, 2);
            $table->decimal('projects_percentage', 5, 2);
            $table->decimal('personal_percentage', 5, 2);
            $table->date('effective_from');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_allocation_settings');
    }
};
