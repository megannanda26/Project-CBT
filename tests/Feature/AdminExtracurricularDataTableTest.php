<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExtracurricularDataTableTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  list<string>  $columns
     * @param  array{column: int, dir: string}|null  $order
     * @return array<string, mixed>
     */
    private function tableParams(array $columns, ?array $order = null): array
    {
        $payload = [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => '', 'regex' => 'false'],
            'columns' => collect($columns)
                ->map(fn (string $name) => [
                    'data' => $name,
                    'name' => $name,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => ['value' => '', 'regex' => 'false'],
                ])
                ->values()
                ->all(),
        ];

        if ($order !== null) {
            $payload['order'] = [$order];
        }

        return $payload;
    }

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeExtracurricular(
        string $name,
        string $category = Extracurricular::CATEGORY_EXTRACURRICULAR,
        string $schedule = 'Senin, 15:30 - 17:00',
        ?User $instructor = null,
        ?string $subCategory = 'Olahraga'
    ): Extracurricular {
        return Extracurricular::create([
            'name' => $name,
            'category' => $category,
            'sub_category' => $subCategory,
            'schedule' => $schedule,
            'user_id' => $instructor?->id,
        ]);
    }

    private function attachStudent(Extracurricular $extracurricular, string $nis): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => 'Siswa '.$nis,
            'grade_class' => 'XI RPL 1',
            'gender' => 'L',
        ]);

        ExtracurricularStudent::create([
            'student_id' => $student->id,
            'extracurricular_id' => $extracurricular->id,
            'registration_status' => 'accepted',
            'registered_at' => now(),
        ]);
    }

    public function test_guest_cannot_access_extracurricular_data(): void
    {
        $this->get(route('admin.extracurriculars.index'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_extracurricular_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('admin.extracurriculars.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_extracurricular_index(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.extracurriculars.index'))
            ->assertOk()
            ->assertSee('extracurriculars-table')
            ->assertSee('Semua Kategori')
            ->assertSee('Semua Jadwal')
            ->assertSee('Semua Pembina');
    }

    public function test_admin_gets_datatable_payload(): void
    {
        $this->makeExtracurricular('Basket');

        $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.extracurriculars.index'))
            ->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['DT_RowIndex', 'name_with_description', 'category_badge', 'schedule', 'instructor_badge', 'students_total', 'action'],
                ],
            ]);
    }

    public function test_filters_by_category_schedule_and_instructor(): void
    {
        $instructor = User::factory()->create(['name' => 'Pak Pembina', 'role' => 'instructor']);

        $this->makeExtracurricular('Basket', Extracurricular::CATEGORY_EXTRACURRICULAR, 'Senin, 15:30 - 17:00', $instructor, 'Olahraga');
        $this->makeExtracurricular('Paduan Suara', Extracurricular::CATEGORY_SENI_BUDAYA, 'Rabu, 15:30 - 17:00', null, 'Kesenian');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.extracurriculars.index', [
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'schedule' => 'Senin, 15:30 - 17:00',
                'instructor_id' => $instructor->id,
            ]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Basket', $response->json('data.0.name_with_description'));
    }

    public function test_search_matches_extracurricular_name(): void
    {
        $this->makeExtracurricular('Basket');
        $this->makeExtracurricular('Paduan Suara');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.extracurriculars.index', ['search' => ['value' => 'Paduan']]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Paduan Suara', $response->json('data.0.name_with_description'));
    }

    public function test_sort_by_name_ascending(): void
    {
        $this->makeExtracurricular('Volly');
        $this->makeExtracurricular('Basket');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.extracurriculars.index', $this->tableParams(
                ['DT_RowIndex', 'name', 'category', 'schedule', 'instructor_id', 'students_count', 'action'],
                ['column' => 1, 'dir' => 'asc']
            )));

        $response->assertOk();
        $this->assertStringContainsString('Basket', $response->json('data.0.name_with_description'));
        $this->assertStringContainsString('Volly', $response->json('data.1.name_with_description'));
    }

    public function test_sort_by_students_count_descending(): void
    {
        $popular = $this->makeExtracurricular('Basket');
        $this->makeExtracurricular('Volly');

        $this->attachStudent($popular, '10245001');
        $this->attachStudent($popular, '10245002');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.extracurriculars.index', $this->tableParams(
                ['DT_RowIndex', 'name', 'category', 'schedule', 'instructor_id', 'students_count', 'action'],
                ['column' => 5, 'dir' => 'desc']
            )));

        $response->assertOk();
        $this->assertStringContainsString('Basket', $response->json('data.0.name_with_description'));
        $this->assertStringContainsString('2 Siswa', $response->json('data.0.students_total'));
        $this->assertStringContainsString('0 Siswa', $response->json('data.1.students_total'));
    }
}
