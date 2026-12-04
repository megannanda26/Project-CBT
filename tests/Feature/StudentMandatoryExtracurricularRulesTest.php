<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StudentMandatoryExtracurricularRulesTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeStudent(string $gradeClass, string $gender, string $nis): Student
    {
        $user = User::factory()->create(['role' => 'student']);

        return Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => 'Siswa '.$nis,
            'grade_class' => $gradeClass,
            'gender' => $gender,
        ]);
    }

    /**
     * @return array<string, Extracurricular>
     */
    private function seedAllCategories(): array
    {
        return [
            'pramuka' => Extracurricular::create([
                'name' => 'Pramuka',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Kepemimpinan',
                'schedule' => 'Sabtu, 08:00 - 10:00',
            ]),
            'basket' => Extracurricular::create([
                'name' => 'Basket',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'schedule' => 'Senin, 15:30 - 17:00',
            ]),
            'volly' => Extracurricular::create([
                'name' => 'Volly',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'schedule' => 'Rabu, 15:30 - 17:00',
            ]),
            'produktif' => Extracurricular::create([
                'name' => 'Web Programming',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'sub_category' => 'Teknologi',
                'schedule' => 'Selasa, 15:30 - 17:00',
            ]),
            'produktif2' => Extracurricular::create([
                'name' => 'Desain Grafis',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'sub_category' => 'Teknologi',
                'schedule' => 'Kamis, 15:30 - 17:00',
            ]),
            'seni' => Extracurricular::create([
                'name' => 'Seni Tari & Musik',
                'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
                'sub_category' => 'Kesenian',
                'schedule' => 'Kamis, 15:30 - 17:00',
            ]),
            'seni2' => Extracurricular::create([
                'name' => 'Paduan Suara',
                'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
                'sub_category' => 'Kesenian',
                'schedule' => 'Jumat, 15:30 - 17:00',
            ]),
            'keputrian' => Extracurricular::create([
                'name' => 'Keputrian Wikrama',
                'category' => Extracurricular::CATEGORY_KEPUTRIAN,
                'sub_category' => 'Keterampilan',
                'schedule' => 'Jumat, 11:30 - 13:00',
            ]),
        ];
    }

    public function test_admin_can_only_store_valid_main_categories_with_optional_sub_category(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.extracurriculars.store'), [
                'name' => 'Futsal',
                'category' => 'Olahraga',
                'schedule' => 'Senin, 15:30 - 17:00',
            ])
            ->assertSessionHasErrors('category');

        $this->actingAs($admin)
            ->post(route('admin.extracurriculars.store'), [
                'name' => 'Futsal',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'schedule' => 'Senin, 15:30 - 17:00',
            ])
            ->assertRedirect(route('admin.extracurriculars.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('extracurriculars', [
            'name' => 'Futsal',
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Olahraga',
        ]);
    }

    public function test_grade_ten_student_is_auto_enrolled_in_pramuka_on_import_and_manual_create(): void
    {
        $ekskuls = $this->seedAllCategories();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'role' => 'student',
                'name' => 'Siswa Manual X',
                'email' => 'manualx@example.com',
                'nis' => '100001',
                'grade_class' => 'X PPLG 1',
                'gender' => 'L',
            ])
            ->assertRedirect(route('admin.users.index'));

        $manualStudent = Student::where('nis', '100001')->firstOrFail();

        $this->assertDatabaseHas('extracurricular_student', [
            'student_id' => $manualStudent->id,
            'extracurricular_id' => $ekskuls['pramuka']->id,
            'registration_status' => 'accepted',
        ]);

        $csv = UploadedFile::fake()->createWithContent(
            'students.csv',
            "NIS,Nama Lengkap,Email,Jenis Kelamin,No HP\n100002,Siswa Import X,importx@example.com,P,08123456789"
        );

        $this->actingAs($admin)
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'X',
                'file' => $csv,
            ])
            ->assertRedirect(route('admin.users.index'));

        $importedStudent = Student::where('nis', '100002')->firstOrFail();

        $this->assertDatabaseHas('extracurricular_student', [
            'student_id' => $importedStudent->id,
            'extracurricular_id' => $ekskuls['pramuka']->id,
            'registration_status' => 'accepted',
        ]);
    }

    public function test_grade_ten_male_has_max_three_slots_and_is_blocked_from_produktif_and_keputrian(): void
    {
        $ekskuls = $this->seedAllCategories();
        $student = $this->makeStudent('X RPL 1', 'L', '101001');
        $student->enrollMandatoryPramuka();

        $reason = ['registration_reason' => 'Ingin mengembangkan bakat dan minat saya.'];

        // Daftar 1 ekskul biasa (Basket) -> boleh
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['basket']), $reason)
            ->assertRedirect(route('student.dashboard'));

        // Daftar ekskul biasa kedua (Volly) -> ditolak
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['volly']), $reason)
            ->assertSessionHas('error');

        // Daftar Produktif -> ditolak (khusus kelas XI)
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['produktif']), $reason)
            ->assertSessionHas('error');

        // Daftar Keputrian -> ditolak (khusus perempuan)
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['keputrian']), $reason)
            ->assertSessionHas('error');

        // Daftar 1 Seni Budaya -> boleh
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['seni']), $reason)
            ->assertRedirect(route('student.dashboard'));

        // Daftar Seni Budaya kedua -> ditolak
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['seni2']), $reason)
            ->assertSessionHas('error');

        $this->assertSame(3, $student->enrollments()->count());
        $this->assertSame(3, $student->expectedMandatoryCount());
    }

    public function test_grade_ten_female_has_four_slots_including_keputrian_and_cannot_leave_pramuka(): void
    {
        $ekskuls = $this->seedAllCategories();
        $student = $this->makeStudent('X PPLG 2', 'P', '101002');
        $student->enrollMandatoryPramuka();
        $reason = ['registration_reason' => 'Mengikuti kegiatan pengembangan diri.'];

        $this->actingAs($student->user)->post(route('student.extracurriculars.apply', $ekskuls['basket']), $reason)->assertRedirect();
        $this->actingAs($student->user)->post(route('student.extracurriculars.apply', $ekskuls['seni']), $reason)->assertRedirect();
        $this->actingAs($student->user)->post(route('student.extracurriculars.apply', $ekskuls['keputrian']), $reason)->assertRedirect();

        $this->assertSame(4, $student->enrollments()->count());
        $this->assertSame(4, $student->expectedMandatoryCount());

        // Siswa kelas X tidak bisa mengajukan keluar dari Pramuka
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.leave', $ekskuls['pramuka']), [
                'exit_reason' => 'Ingin keluar dari pramuka.',
            ])
            ->assertSessionHas('error');
    }

    public function test_grade_eleven_male_and_female_follow_produktif_and_keputrian_rules(): void
    {
        $ekskuls = $this->seedAllCategories();
        $male = $this->makeStudent('XI RPL 1', 'L', '111001');
        $female = $this->makeStudent('XI RPL 2', 'P', '111002');
        $reason = ['registration_reason' => 'Menambah portofolio kompetensi.'];

        // Laki-laki kelas XI: 1 biasa + 1 produktif + 1 seni budaya = 3
        $this->actingAs($male->user)->post(route('student.extracurriculars.apply', $ekskuls['basket']), $reason)->assertRedirect();
        $this->actingAs($male->user)->post(route('student.extracurriculars.apply', $ekskuls['produktif']), $reason)->assertRedirect();
        $this->actingAs($male->user)->post(route('student.extracurriculars.apply', $ekskuls['produktif2']), $reason)->assertSessionHas('error');
        $this->actingAs($male->user)->post(route('student.extracurriculars.apply', $ekskuls['seni']), $reason)->assertRedirect();
        $this->actingAs($male->user)->post(route('student.extracurriculars.apply', $ekskuls['keputrian']), $reason)->assertSessionHas('error');

        $this->assertSame(3, $male->enrollments()->count());

        // Perempuan kelas XI: 1 biasa + 1 produktif + 1 seni budaya + 1 keputrian = 4
        $this->actingAs($female->user)->post(route('student.extracurriculars.apply', $ekskuls['basket']), $reason)->assertRedirect();
        $this->actingAs($female->user)->post(route('student.extracurriculars.apply', $ekskuls['produktif']), $reason)->assertRedirect();
        $this->actingAs($female->user)->post(route('student.extracurriculars.apply', $ekskuls['seni']), $reason)->assertRedirect();
        $this->actingAs($female->user)->post(route('student.extracurriculars.apply', $ekskuls['keputrian']), $reason)->assertRedirect();

        $this->assertSame(4, $female->enrollments()->count());
    }

    public function test_student_can_cancel_pending_and_admin_can_approve_registration_and_exit_request(): void
    {
        $ekskuls = $this->seedAllCategories();
        $admin = $this->makeAdmin();
        $student = $this->makeStudent('XI TKJ 1', 'L', '111003');

        // Apply tanpa alasan ditolak validasi
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.apply', $ekskuls['basket']), [])
            ->assertSessionHasErrors('registration_reason');

        // Apply Basket (pending) dengan alasan lalu cancel
        $this->actingAs($student->user)->post(route('student.extracurriculars.apply', $ekskuls['basket']), [
            'registration_reason' => 'Ingin ikut tim basket sekolah.',
        ]);
        $this->actingAs($student->user)->delete(route('student.extracurriculars.cancel', $ekskuls['basket']));

        $this->assertDatabaseMissing('extracurricular_student', [
            'student_id' => $student->id,
            'extracurricular_id' => $ekskuls['basket']->id,
        ]);

        // Daftar Volly (pending) dengan alasan, admin approve -> accepted
        $this->actingAs($student->user)->post(route('student.extracurriculars.apply', $ekskuls['volly']), [
            'registration_reason' => 'Tertarik memperdalam teknik passing dan spike.',
        ]);
        $registration = ExtracurricularStudent::where('student_id', $student->id)->firstOrFail();
        $this->assertSame('Tertarik memperdalam teknik passing dan spike.', $registration->registration_reason);

        $this->actingAs($admin)->patch(route('admin.registrations.approve', $registration));
        $this->assertSame('accepted', $registration->fresh()->registration_status);

        // Ajukan keluar tanpa alasan ditolak validasi
        $this->actingAs($student->user)
            ->post(route('student.extracurriculars.leave', $ekskuls['volly']), [])
            ->assertSessionHasErrors('exit_reason');

        // Ajukan keluar dengan alasan -> tersimpan & tampil di tabel verifikasi admin
        $this->actingAs($student->user)->post(route('student.extracurriculars.leave', $ekskuls['volly']), [
            'exit_reason' => 'Jadwal bentrok dengan persiapan lomba LKS.',
        ]);
        $this->assertSame('exit_request', $registration->fresh()->registration_status);
        $this->assertSame('Jadwal bentrok dengan persiapan lomba LKS.', $registration->fresh()->exit_reason);

        $adminJson = $this->actingAs($admin)->getJson(route('admin.registrations.index'));
        $adminJson->assertOk();
        $this->assertStringContainsString('Jadwal bentrok dengan persiapan lomba LKS.', $adminJson->json('data.0.reason_data'));

        // Admin approve pengajuan keluar -> row terhapus dan slot terbuka lagi
        $this->actingAs($admin)->patch(route('admin.registrations.approve', $registration));
        $this->assertDatabaseMissing('extracurricular_student', ['id' => $registration->id]);
    }

    public function test_instructor_attendance_and_student_attendance_work_with_multiple_enrollments(): void
    {
        $ekskuls = $this->seedAllCategories();
        $instructor = User::factory()->create(['role' => 'instructor']);
        $ekskuls['basket']->update(['user_id' => $instructor->id]);

        $student = $this->makeStudent('XI RPL 1', 'L', '111004');
        ExtracurricularStudent::create([
            'student_id' => $student->id,
            'extracurricular_id' => $ekskuls['basket']->id,
            'registration_status' => 'accepted',
            'registered_at' => now(),
        ]);

        $activity = Activity::create([
            'extracurricular_id' => $ekskuls['basket']->id,
            'title' => 'Latihan Multi Ekskul',
            'activity_date' => '2026-12-01',
        ]);

        $this->actingAs($instructor)
            ->get(route('instructor.attendances.show', [
                'activity' => $activity,
                'grade_class' => 'XI RPL 1',
                'status' => 'hadir',
            ]))
            ->assertOk()
            ->assertSee($student->full_name)
            ->assertSee('id="filter-search"', false)
            ->assertSee('id="filter-kelas"', false)
            ->assertSee('id="filter-gender"', false)
            ->assertSee('id="filter-status"', false);

        Attendance::create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);

        $this->actingAs($student->user)
            ->get(route('student.attendances.index'))
            ->assertOk()
            ->assertSee('Latihan Multi Ekskul')
            ->assertSee('Basket');
    }
}
