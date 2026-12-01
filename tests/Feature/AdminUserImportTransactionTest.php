<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminUserImportTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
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

    public function test_guest_cannot_import_users(): void
    {
        $this->post(route('admin.users.import'), [
            'type' => 'student',
            'file' => $this->makeCsv('students.csv', ['NIS'], [['001']]),
        ])->assertRedirect(route('login'));
    }

    public function test_student_import_keeps_processing_when_one_row_fails(): void
    {
        User::factory()->create([
            'name' => 'Akun Lama',
            'email' => 'bentrok@example.com',
            'role' => 'instructor',
        ]);

        $file = $this->makeCsv(
            'students.csv',
            ['NIS', 'Nama Lengkap', 'Email', 'Jenis Kelamin', 'No HP'],
            [
                ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                ['1002', 'Siswa Dua', 'bentrok@example.com', 'L', '082222222222'],
                ['1003', 'Siswa Tiga', 'tiga@example.com', 'P', '083333333333'],
            ]
        );

        $response = $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'X',
                'file' => $file,
            ]);

        $response->assertRedirect(route('admin.users.import.form'));
        $response->assertSessionHas('import_failures');

        $failures = session('import_failures');

        $this->assertCount(1, $failures);
        $this->assertSame(3, $failures[0]['row']);
        $this->assertSame('database', $failures[0]['attribute']);

        $this->assertDatabaseHas('students', ['nis' => '1001', 'full_name' => 'Siswa Satu']);
        $this->assertDatabaseMissing('students', ['nis' => '1002']);
        $this->assertDatabaseHas('students', ['nis' => '1003', 'full_name' => 'Siswa Tiga']);

        $this->assertDatabaseHas('users', ['email' => 'satu@example.com', 'role' => 'student']);
        $this->assertDatabaseHas('users', ['email' => 'tiga@example.com', 'role' => 'student']);
        $this->assertSame(1, User::where('email', 'bentrok@example.com')->count());
    }

    public function test_instructor_import_keeps_processing_when_one_row_fails(): void
    {
        $file = $this->makeCsv(
            'instructors.csv',
            ['Nama Lengkap', 'Email'],
            [
                ['Instruktur Satu', 'instruktur1@example.com'],
                [str_repeat('A', 300), 'instruktur2@example.com'],
                ['Instruktur Tiga', 'instruktur3@example.com'],
            ]
        );

        $response = $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'instructor',
                'file' => $file,
            ]);

        $response->assertRedirect(route('admin.users.import.form'));
        $response->assertSessionHas('import_failures');

        $failures = session('import_failures');

        $this->assertCount(1, $failures);
        $this->assertSame(3, $failures[0]['row']);

        $this->assertDatabaseHas('users', ['email' => 'instruktur1@example.com', 'role' => 'instructor']);
        $this->assertDatabaseMissing('users', ['email' => 'instruktur2@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'instruktur3@example.com', 'role' => 'instructor']);
    }

    public function test_import_report_contains_both_validation_and_database_failures(): void
    {
        User::factory()->create([
            'name' => 'Akun Lama',
            'email' => 'bentrok@example.com',
            'role' => 'instructor',
        ]);

        $file = $this->makeCsv(
            'students.csv',
            ['NIS', 'Nama Lengkap', 'Email', 'Jenis Kelamin', 'No HP'],
            [
                ['1001', 'Siswa Satu', 'satu@example.com', 'L', '081111111111'],
                ['1001', 'Siswa Duplikat', 'duplikat@example.com', 'L', '082222222222'],
                ['1003', 'Siswa Tiga', 'bentrok@example.com', 'P', '083333333333'],
            ]
        );

        $this->actingAs($this->makeAdmin())
            ->from(route('admin.users.import.form'))
            ->post(route('admin.users.import'), [
                'type' => 'student',
                'grade_level' => 'XI',
                'file' => $file,
            ])
            ->assertSessionHas('import_failures');

        $failures = collect(session('import_failures'));

        $this->assertTrue($failures->contains('attribute', 'nis'));
        $this->assertTrue($failures->contains('attribute', 'database'));
    }
}
