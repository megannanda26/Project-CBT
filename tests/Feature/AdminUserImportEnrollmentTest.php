<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminUserImportEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeExtracurricular(string $name = 'Basket'): Extracurricular
    {
        return Extracurricular::create([
            'name' => $name,
            'category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);
    }

    /**
     * @param  list<string>  $headings
     * @param  list<list<string>>  $rows
     */
    private function makeCsv(string $filename, array $headings, array $rows): UploadedFile
    {
        $lines = [implode(',', $headings)];

        foreach ($rows as $row) {
            $lines[] = implode(',', array_map(
                fn (string $value): string => str_contains($value, ',') ? '"'.$value.'"' : $value,
                $row
            ));
        }

        return UploadedFile::fake()->createWithContent($filename, implode("\n", $lines));
    }

    /**
     * @param  list<list<string>>  $rows
     */
    private function studentCsv(array $rows): UploadedFile
    {
        return $this->makeCsv(
            'students.csv',
            ['NIS', 'Nama Lengkap', 'Email', 'Jenis Kelamin', 'No HP'],
            $rows
        );
    }

    public function test_import_form_shows_extracurricular_and_grade_level_options(): void
    {
        $this->makeExtracurricular('Basket');

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.users.import.form'))
            ->assertOk()
            ->assertSee('Daftarkan ke Ekstrakurikuler')
            ->assertSee('Basket')
            ->assertSee('Pilih Kelas')
            ->assertSee('XI');
    }

    public function test_student_import_with_extracurricular_enrolls_as_accepted(): void
    {
        $extracurricular = $this->makeExtracurricular('Basket');

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'XI',
                'extracurricular_id' => $extracurricular->id,
                'file' => $this->studentCsv([
                    ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                    ['1002', 'Siswa Dua', 'dua@example.com', 'P', '082222222222'],
                ]),
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $students = Student::whereIn('nis', ['1001', '1002'])->get();

        $this->assertCount(2, $students);

        foreach ($students as $student) {
            $enrollment = $student->enrollments()->where('extracurricular_id', $extracurricular->id)->first();
            $this->assertNotNull($enrollment);
            $this->assertSame('accepted', $enrollment->registration_status);
            $this->assertSame('XI', $student->grade_class);
            $this->assertNotNull($enrollment->registered_at);
        }
    }

    public function test_student_import_without_extracurricular_stays_pending(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'X',
                'file' => $this->studentCsv([
                    ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                ]),
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $student = Student::where('nis', '1001')->firstOrFail();

        $this->assertCount(0, $student->enrollments);
        $this->assertSame('X', $student->grade_class);
    }

    public function test_grade_level_is_required_for_student_import(): void
    {
        $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'file' => $this->studentCsv([
                    ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                ]),
            ])
            ->assertRedirect(route('admin.users.import.form'))
            ->assertSessionHasErrors('grade_level');

        $this->assertDatabaseMissing('users', ['email' => 'satu@example.com']);
    }

    public function test_invalid_extracurricular_is_rejected_before_any_account_is_created(): void
    {
        $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'X',
                'extracurricular_id' => 999999,
                'file' => $this->studentCsv([
                    ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                ]),
            ])
            ->assertRedirect(route('admin.users.import.form'))
            ->assertSessionHasErrors('extracurricular_id');

        $this->assertDatabaseMissing('users', ['email' => 'satu@example.com']);
        $this->assertDatabaseMissing('students', ['nis' => '1001']);
    }

    public function test_other_rows_still_enrolled_when_one_row_fails(): void
    {
        $extracurricular = $this->makeExtracurricular('Basket');

        User::factory()->create([
            'name' => 'Akun Lama',
            'email' => 'bentrok@example.com',
            'role' => 'instructor',
        ]);

        $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'X',
                'extracurricular_id' => $extracurricular->id,
                'file' => $this->studentCsv([
                    ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                    ['1002', 'Siswa Dua', 'bentrok@example.com', 'L', '082222222222'],
                    ['1003', 'Siswa Tiga', 'tiga@example.com', 'P', '083333333333'],
                ]),
            ])
            ->assertRedirect(route('admin.users.import.form'))
            ->assertSessionHas('import_failures');

        $this->assertDatabaseMissing('students', ['nis' => '1002']);

        foreach (['1001', '1003'] as $nis) {
            $student = Student::where('nis', $nis)->firstOrFail();
            $enrollment = $student->enrollments()->where('extracurricular_id', $extracurricular->id)->first();

            $this->assertNotNull($enrollment);
            $this->assertSame('accepted', $enrollment->registration_status);
            $this->assertSame('X', $student->grade_class);
        }
    }

    public function test_instructor_import_does_not_require_grade_level_or_enroll_into_extracurricular(): void
    {
        $extracurricular = $this->makeExtracurricular('Basket');

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.users.import'), [
                'type' => 'instructor',
                'extracurricular_id' => $extracurricular->id,
                'file' => $this->makeCsv('instructors.csv', ['Nama Lengkap', 'Email'], [
                    ['Instruktur Baru', 'instruktur.baru@example.com'],
                ]),
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'instruktur.baru@example.com',
            'role' => 'instructor',
        ]);
        $this->assertDatabaseCount('students', 0);
    }
}
