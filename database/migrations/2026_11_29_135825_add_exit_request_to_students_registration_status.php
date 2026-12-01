<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE students MODIFY COLUMN registration_status ENUM('pending','accepted','rejected','exit_request') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE students MODIFY COLUMN registration_status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending'");
    }
};
