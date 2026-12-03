<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pivot extracurricular_student untuk mendukung banyak ekskul per siswa,
     * migrasikan pendaftaran lama dari tabel students, lalu hapus kolom tunggal lama.
     */
    public function up(): void
    {
        Schema::create('extracurricular_student', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('extracurricular_id')->constrained('extracurriculars')->cascadeOnDelete();
            $table->enum('registration_status', ['pending', 'accepted', 'rejected', 'exit_request'])->default('pending');
            $table->dateTime('registered_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'extracurricular_id']);
        });

        $existingEnrollments = DB::table('students')
            ->whereNotNull('extracurricular_id')
            ->get(['id', 'extracurricular_id', 'registration_status', 'registered_at', 'created_at', 'updated_at']);

        $now = now();

        foreach ($existingEnrollments as $row) {
            DB::table('extracurricular_student')->insertOrIgnore([
                'student_id' => $row->id,
                'extracurricular_id' => $row->extracurricular_id,
                'registration_status' => $row->registration_status ?: 'pending',
                'registered_at' => $row->registered_at,
                'created_at' => $row->created_at ?? $now,
                'updated_at' => $row->updated_at ?? $now,
            ]);
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS extracurriculars_before_delete');
        }

        Schema::table('students', function (Blueprint $table): void {
            $table->dropForeign(['extracurricular_id']);
            $table->dropColumn(['extracurricular_id', 'registration_status', 'registered_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->foreignId('extracurricular_id')->nullable()->constrained('extracurriculars')->nullOnDelete();
            $table->enum('registration_status', ['pending', 'accepted', 'rejected', 'exit_request'])->default('pending');
            $table->dateTime('registered_at')->nullable();
        });

        $firstEnrollments = DB::table('extracurricular_student')
            ->orderBy('id')
            ->get()
            ->unique('student_id');

        foreach ($firstEnrollments as $enrollment) {
            DB::table('students')
                ->where('id', $enrollment->student_id)
                ->update([
                    'extracurricular_id' => $enrollment->extracurricular_id,
                    'registration_status' => $enrollment->registration_status,
                    'registered_at' => $enrollment->registered_at,
                ]);
        }

        Schema::dropIfExists('extracurricular_student');
    }
};
