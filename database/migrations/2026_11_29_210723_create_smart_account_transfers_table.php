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
        Schema::create('smart_account_transfers', function (Blueprint $table) {
            $table->id();
            // Both plain strings, not foreign keys - the four Smart
            // Finance accounts are a fixed set (Expense::ACCOUNTS), the
            // same way an Expense's own 'account' column already works.
            $table->string('from_account');
            $table->string('to_account');
            $table->decimal('amount', 10, 2);
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_account_transfers');
    }
};
