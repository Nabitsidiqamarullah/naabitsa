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
            $table->integer('default_leave_quota')->default(12)->after('max_radius_meters');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->integer('leave_quota')->nullable()->after('status')->comment('Jika null, ikuti default_leave_quota dari work_settings');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('leave_quota');
        });

        Schema::table('work_settings', function (Blueprint $table) {
            $table->dropColumn('default_leave_quota');
        });
    }
};
