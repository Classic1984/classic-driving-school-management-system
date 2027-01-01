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
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('reference_number')->nullable()->unique()->after('id');
            $table->string('vendor')->nullable()->after('description');
            $table->string('payment_method')->nullable()->after('vendor');
            $table->string('department')->nullable()->after('payment_method');
            $table->foreignId('vehicle_id')->nullable()->after('department')->constrained()->nullOnDelete();
            // Set by a Director at approve() time, only required when the
            // expense's category would push that month's budget past 100%
            // - see ExpenseBudget::usageFor() and ExpenseApprovalController.
            $table->text('budget_override_justification')->nullable()->after('rejection_reason');
        });

        // Backfill every pre-existing expense with a reference number too,
        // so the column reads as "every expense has one" rather than "only
        // ones created after this date do" - numbered sequentially per
        // calendar year of its expense_date, oldest first.
        $sequenceByYear = [];

        DB::table('expenses')->orderBy('expense_date')->orderBy('id')->select('id', 'expense_date')->get()->each(function ($expense) use (&$sequenceByYear) {
            $year = date('Y', strtotime($expense->expense_date));
            $sequenceByYear[$year] = ($sequenceByYear[$year] ?? 0) + 1;

            DB::table('expenses')->where('id', $expense->id)->update([
                'reference_number' => sprintf('CDS-EXP-%s-%06d', $year, $sequenceByYear[$year]),
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropColumn(['reference_number', 'vendor', 'payment_method', 'department', 'vehicle_id', 'budget_override_justification']);
        });
    }
};
