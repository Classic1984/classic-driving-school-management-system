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
        Schema::table('expenses', function (Blueprint $table) {
            // Which Smart Finance account this expense draws from (or, for
            // an investment/saving return, which account it tops back up).
            // Nullable so existing historical rows (recorded before Smart
            // Finance existed) are left alone rather than guessed at - only
            // new expenses are required to pick one, see
            // StoreExpenseRequest.
            $table->string('account')->nullable()->after('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('account');
        });
    }
};
