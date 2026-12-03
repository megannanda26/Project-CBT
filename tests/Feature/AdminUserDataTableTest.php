<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserDataTableTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeStudent(string $name, string $nis, string $gradeClass, ?Extracurricular $extracurricular = null): User
    {
        $user = User::factory()->create([
            'name' => $name,
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => $name,
            'grade_class' => $gradeClass,
            'gender' => 'L',
        ]);

        if ($extracurricular) {
            ExtracurricularStudent::create([
                'student_id' => $student->id,
                'extracurricular_id' => $extracurricular->id,
                'registration_status' => 'pending',
                'registered_at' => now(),
            ]);
        }

        return $user;
    }

    public function test_guest_cannot_access_users_data(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_users_data(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_users_index(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('users-table')
            ->assertSee('Semua Kelas')
            ->assertSee('Semua Ekskul')
            ->assertSee('Jenis Kelamin')
            ->assertDontSee('Detail Tambahan');
    }

    public function test_admin_gets_datatable_payload(): void
    {
        $this->makeStudent('Budi Santoso', '10245001', 'XI RPL 1');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['DT_RowIndex', 'name_with_nis', 'grade_class', 'extracurricular_name', 'gender', 'role_badge', 'action'],
                ],
            ]);
    }

    public function test_payload_contains_class_extracurricular_and_gender_columns(): void
    {
        $instructor = User::factory()->create(['name' => 'Pembina Basket', 'role' => 'instructor']);

        $basket = Extracurricular::create([
            'name' => 'Basket',
            'schedule' => 'Senin, 15:00',
            'user_id' => $instructor->id,
        ]);

        $this->makeStudent('Budi Santoso', '10245001', 'XI', $basket);

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index'));

        $response->assertOk();

        $studentRow = collect($response->json('data'))->firstWhere(fn (array $row): bool => str_contains($row['name_with_nis'], 'Budi Santoso'));
        $instructorRow = collect($response->json('data'))->firstWhere(fn (array $row): bool => str_contains($row['name_with_nis'], 'Pembina Basket'));

        $this->assertSame('XI', $studentRow['grade_class']);
        $this->assertSame('Basket', $studentRow['extracurricular_name']);
        $this->assertSame('Laki-laki', $studentRow['gender']);

        $this->assertSame('-', $instructorRow['grade_class']);
        $this->assertSame('Basket', $instructorRow['extracurricular_name']);
        $this->assertSame('-', $instructorRow['gender']);
    }

    public function test_grade_class_filter_only_returns_matching_students(): void
    {
        $this->makeStudent('Siswa XI', '10245001', 'XI RPL 1');
        $this->makeStudent('Siswa XII', '10245002', 'XII RPL 2');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index', ['grade_class' => 'XI RPL 1']));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsTotal'));
        $this->assertStringContainsString('Siswa XI', $response->json('data.0.name_with_nis'));
    }

    public function test_extracurricular_filter_returns_members_and_coaching_instructor(): void
    {
        $instructor = User::factory()->create(['name' => 'Pembina Basket', 'role' => 'instructor']);

        $basket = Extracurricular::create([
            'name' => 'Basket',
            'schedule' => 'Senin, 15:00',
            'user_id' => $instructor->id,
        ]);

        $volly = Extracurricular::create([
            'name' => 'Volly',
            'schedule' => 'Selasa, 15:00',
        ]);

        $this->makeStudent('Anggota Basket', '10245001', 'XI RPL 1', $basket);
        $this->makeStudent('Anggota Volly', '10245002', 'XI RPL 1', $volly);

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index', ['extracurricular_id' => $basket->id]));

        $response->assertOk();
        $this->assertSame(2, $response->json('recordsTotal'));

        $names = collect($response->json('data'))->pluck('name_with_nis')->implode(' ');
        $this->assertStringContainsString('Anggota Basket', $names);
        $this->assertStringContainsString('Pembina Basket', $names);
        $this->assertStringNotContainsString('Anggota Volly', $names);
    }

    public function test_search_still_matches_name_and_nis(): void
    {
        $this->makeStudent('Budi Santoso', '10245001', 'XI RPL 1');
        $this->makeStudent('Siti Aminah', '10245002', 'XI RPL 1');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index', ['search' => ['value' => '10245001']]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertCount(1, $response->json('data'));
        $this->assertStringContainsString('Budi Santoso', $response->json('data.0.name_with_nis'));
    }

    public function test_sort_by_name_ascending(): void
    {
        $this->makeStudent('Zaki Pratama', '10245001', 'XI RPL 1');
        $this->makeStudent('Ahmad Fauzi', '10245002', 'XI RPL 1');

        $columns = collect([
            'DT_RowIndex',
            'name',
            'grade_class',
            'extracurricular_name',
            'gender',
            'role',
            'action',
        ])->map(fn (string $name) => [
            'data' => $name,
            'name' => $name,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])->values()->all();

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.users.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => '', 'regex' => 'false'],
                'columns' => $columns,
                'order' => [['column' => 1, 'dir' => 'asc']],
            ]));

        $response->assertOk();
        $this->assertStringContainsString('Ahmad Fauzi', $response->json('data.0.name_with_nis'));
        $this->assertStringContainsString('Zaki Pratama', $response->json('data.1.name_with_nis'));
    }
}
