<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Saat ekstrakurikuler dihapus, siswa yang masih terdaftar di dalamnya
     * dikembalikan ke status pending agar tidak menjadi "accepted" tanpa ekskul.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER extracurriculars_before_delete
            BEFORE DELETE ON extracurriculars
            FOR EACH ROW
            BEGIN
                UPDATE students
                SET registration_status = 'pending',
                    registered_at = NULL,
                    updated_at = CURRENT_TIMESTAMP
                WHERE extracurricular_id = OLD.id;
            END
        SQL);
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS extracurriculars_before_delete');
    }
};
