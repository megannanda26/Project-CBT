<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationDataTableTest extends TestCase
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

    private function makeExtracurricular(string $name): Extracurricular
    {
        return Extracurricular::create([
            'name' => $name,
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);
    }

    private function makeRegistration(string $fullName, string $nis, Extracurricular $extracurricular, string $status = 'pending', ?string $registeredAt = null): ExtracurricularStudent
    {
        $user = User::factory()->create(['name' => $fullName, 'role' => 'student']);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => $fullName,
            'grade_class' => 'XI RPL 1',
            'gender' => 'L',
        ]);

        return ExtracurricularStudent::create([
            'student_id' => $student->id,
            'extracurricular_id' => $extracurricular->id,
            'registration_status' => $status,
            'registered_at' => $registeredAt ?? now(),
        ]);
    }

    public function test_guest_cannot_access_registration_data(): void
    {
        $this->get(route('admin.registrations.index'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_registration_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('admin.registrations.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_registration_index(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee('registrations-table')
            ->assertSee('Semua Pendaftaran')
            ->assertSee('Semua Ekskul');
    }

    public function test_admin_gets_datatable_payload(): void
    {
        $this->makeRegistration('Budi Santoso', '10245001', $this->makeExtracurricular('Basket'));

        $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.registrations.index'))
            ->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['DT_RowIndex', 'student_data', 'extracurricular_data', 'registered_at_formatted', 'reason_data', 'status_badge', 'action'],
                ],
            ]);
    }

    public function test_filters_by_status_and_extracurricular(): void
    {
        $basket = $this->makeExtracurricular('Basket');
        $volly = $this->makeExtracurricular('Volly');

        $this->makeRegistration('Anggota Basket', '10245001', $basket, 'accepted');
        $this->makeRegistration('Anggota Volly', '10245002', $volly, 'accepted');
        $this->makeRegistration('Pending Basket', '10245003', $basket, 'pending');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.registrations.index', [
                'status' => 'accepted',
                'extracurricular_id' => $basket->id,
            ]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Anggota Basket', $response->json('data.0.student_data'));
    }

    public function test_search_matches_student_name_and_nis(): void
    {
        $basket = $this->makeExtracurricular('Basket');

        $this->makeRegistration('Budi Santoso', '10245001', $basket);
        $this->makeRegistration('Siti Aminah', '10245002', $basket);

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.registrations.index', ['search' => ['value' => '10245002']]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Siti Aminah', $response->json('data.0.student_data'));
    }

    public function test_sort_by_student_name_ascending(): void
    {
        $basket = $this->makeExtracurricular('Basket');

        $this->makeRegistration('Zaki', '10245001', $basket);
        $this->makeRegistration('Ahmad', '10245002', $basket);

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.registrations.index', $this->tableParams(
                ['DT_RowIndex', 'full_name', 'extracurricular_id', 'registered_at', 'registration_status', 'action'],
                ['column' => 1, 'dir' => 'asc']
            )));

        $response->assertOk();
        $this->assertStringContainsString('Ahmad', $response->json('data.0.student_data'));
        $this->assertStringContainsString('Zaki', $response->json('data.1.student_data'));
    }

    public function test_sort_by_registered_at_descending(): void
    {
        $basket = $this->makeExtracurricular('Basket');

        $this->makeRegistration('Pendaftar Lama', '10245001', $basket, 'pending', '2026-01-01 08:00:00');
        $this->makeRegistration('Pendaftar Baru', '10245002', $basket, 'pending', '2026-02-01 08:00:00');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.registrations.index', $this->tableParams(
                ['DT_RowIndex', 'full_name', 'extracurricular_id', 'registered_at', 'registration_status', 'action'],
                ['column' => 3, 'dir' => 'desc']
            )));

        $response->assertOk();
        $this->assertStringContainsString('Pendaftar Baru', $response->json('data.0.student_data'));
        $this->assertStringContainsString('Pendaftar Lama', $response->json('data.1.student_data'));
    }
}
