<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom alasan pendaftaran dan alasan mengajukan keluar pada pivot extracurricular_student.
     */
    public function up(): void
    {
        Schema::table('extracurricular_student', function (Blueprint $table): void {
            $table->text('registration_reason')->nullable()->after('registration_status');
            $table->text('exit_reason')->nullable()->after('registration_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('extracurricular_student', function (Blueprint $table): void {
            $table->dropColumn(['registration_reason', 'exit_reason']);
        });
    }
};
