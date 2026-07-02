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
        Schema::table('work_settings', function (Blueprint $table) {
            $table->decimal('overtime_rate_per_hour', 15, 2)->default(0)->after('work_end_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_settings', function (Blueprint $table) {
            $table->dropColumn('overtime_rate_per_hour');
        });
    }
};
