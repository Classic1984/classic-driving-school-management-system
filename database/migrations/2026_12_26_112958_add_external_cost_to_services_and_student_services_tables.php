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
        Schema::table('services', function (Blueprint $table) {
            $table->decimal('external_cost', 10, 2)->default(0)->after('price');
        });

        Schema::table('student_services', function (Blueprint $table) {
            $table->decimal('external_cost', 10, 2)->default(0)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('external_cost');
        });

        Schema::table('student_services', function (Blueprint $table) {
            $table->dropColumn('external_cost');
        });
    }
};
