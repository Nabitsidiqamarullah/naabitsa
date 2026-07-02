<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan index untuk Email-based Identification pada sistem rekrutmen
     */
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            // Index untuk mencari aplikasi berdasarkan email
            $table->index('email');

            // Composite index untuk cek duplikat per posisi
            $table->unique(['email', 'job_vacancy_id'], 'unique_email_per_vacancy');

            // Index untuk mencari aplikasi berdasarkan status & email
            $table->index(['email', 'status']);

            // Index untuk sorting by created date
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropIndex('job_applications_email_index');
            $table->dropUnique('unique_email_per_vacancy');
            $table->dropIndex('job_applications_email_status_index');
            $table->dropIndex('job_applications_created_at_index');
        });
    }
};
