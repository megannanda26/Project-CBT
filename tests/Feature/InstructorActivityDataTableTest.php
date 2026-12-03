<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructorActivityDataTableTest extends TestCase
{
    use RefreshDatabase;

    private function makeInstructorWithEkskul(string $ekskulName = 'Basket'): array
    {
        $instructor = User::factory()->create(['role' => 'instructor', 'name' => 'Pak Pembina']);

        $extracurricular = Extracurricular::create([
            'name' => $ekskulName,
            'category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
            'user_id' => $instructor->id,
        ]);

        return [$instructor, $extracurricular];
    }

    public function test_guest_cannot_access_activities_data(): void
    {
        $this->get(route('instructor.activities.index'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_activities_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('instructor.activities.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_activities_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('instructor.activities.index'))
            ->assertForbidden();
    }

    public function test_instructor_can_view_activities_index(): void
    {
        [$instructor] = $this->makeInstructorWithEkskul();

        $this->actingAs($instructor)
            ->get(route('instructor.activities.index'))
            ->assertOk()
            ->assertSee('activities-table')
            ->assertSee('Semua Ekskul')
            ->assertSee('Semua Status');
    }

    public function test_instructor_gets_datatable_payload(): void
    {
        [$instructor, $extracurricular] = $this->makeInstructorWithEkskul();

        Activity::create([
            'extracurricular_id' => $extracurricular->id,
            'title' => 'Latihan Rutin',
            'activity_date' => '2026-01-10',
            'description' => 'Materi passing',
        ]);

        $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index'))
            ->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['DT_RowIndex', 'activity_date_formatted', 'extracurricular_badge', 'title_with_description', 'rekap', 'export', 'action'],
                ],
            ]);
    }

    public function test_filter_by_extracurricular(): void
    {
        [$instructor, $basket] = $this->makeInstructorWithEkskul('Basket');
        $volly = Extracurricular::create([
            'name' => 'Volly',
            'category' => 'Olahraga',
            'schedule' => 'Selasa, 15:30 - 17:00',
            'user_id' => $instructor->id,
        ]);

        Activity::create(['extracurricular_id' => $basket->id, 'title' => 'Latihan Basket', 'activity_date' => '2026-01-10']);
        Activity::create(['extracurricular_id' => $volly->id, 'title' => 'Latihan Volly', 'activity_date' => '2026-01-11']);

        $response = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index', ['extracurricular_id' => $basket->id]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Latihan Basket', $response->json('data.0.title_with_description'));
    }

    public function test_filter_by_attendance_status(): void
    {
        [$instructor, $extracurricular] = $this->makeInstructorWithEkskul();

        $sudah = Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Sudah Diabsen', 'activity_date' => '2026-01-10']);
        $belum = Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Belum Diabsen', 'activity_date' => '2026-01-11']);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::create([
            'user_id' => $studentUser->id,
            'nis' => '10245001',
            'full_name' => 'Siswa Test',
            'grade_class' => 'XI RPL 1',
            'gender' => 'L',
        ]);

        ExtracurricularStudent::create([
            'student_id' => $student->id,
            'extracurricular_id' => $extracurricular->id,
            'registration_status' => 'accepted',
            'registered_at' => now(),
        ]);

        Attendance::create([
            'activity_id' => $sudah->id,
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);

        $responseSudah = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index', ['attendance_status' => 'sudah']));
        $responseSudah->assertOk();
        $this->assertSame(1, $responseSudah->json('recordsFiltered'));
        $this->assertStringContainsString('Sudah Diabsen', $responseSudah->json('data.0.title_with_description'));

        $responseBelum = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index', ['attendance_status' => 'belum']));
        $responseBelum->assertOk();
        $this->assertSame(1, $responseBelum->json('recordsFiltered'));
        $this->assertStringContainsString('Belum Diabsen', $responseBelum->json('data.0.title_with_description'));
    }

    public function test_search_matches_title(): void
    {
        [$instructor, $extracurricular] = $this->makeInstructorWithEkskul();

        Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Latihan Passing', 'activity_date' => '2026-01-10']);
        Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Pertandingan Uji Coba', 'activity_date' => '2026-01-11']);

        $response = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index', ['search' => ['value' => 'Passing']]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Latihan Passing', $response->json('data.0.title_with_description'));
    }

    public function test_sort_by_date_descending(): void
    {
        [$instructor, $extracurricular] = $this->makeInstructorWithEkskul();

        Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Pertemuan Lama', 'activity_date' => '2026-01-01']);
        Activity::create(['extracurricular_id' => $extracurricular->id, 'title' => 'Pertemuan Baru', 'activity_date' => '2026-06-01']);

        $columns = collect(['DT_RowIndex', 'activity_date', 'extracurricular_id', 'title', 'attendances_count', 'export', 'action'])
            ->map(fn (string $name) => [
                'data' => $name,
                'name' => $name,
                'searchable' => 'true',
                'orderable' => 'true',
                'search' => ['value' => '', 'regex' => 'false'],
            ])->values()->all();

        $response = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => '', 'regex' => 'false'],
                'columns' => $columns,
                'order' => [['column' => 1, 'dir' => 'desc']],
            ]));

        $response->assertOk();
        $this->assertStringContainsString('Pertemuan Baru', $response->json('data.0.title_with_description'));
        $this->assertStringContainsString('Pertemuan Lama', $response->json('data.1.title_with_description'));
    }

    public function test_instructor_only_sees_own_extracurriculars(): void
    {
        [$instructor] = $this->makeInstructorWithEkskul('Basket');
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $otherEkskul = Extracurricular::create([
            'name' => 'Volly',
            'category' => 'Olahraga',
            'schedule' => 'Selasa, 15:30 - 17:00',
            'user_id' => $otherInstructor->id,
        ]);
        Activity::create(['extracurricular_id' => $otherEkskul->id, 'title' => 'Aktivitas Orang Lain', 'activity_date' => '2026-01-10']);

        $response = $this->actingAs($instructor)
            ->getJson(route('instructor.activities.index'));

        $response->assertOk();
        $this->assertSame(0, $response->json('recordsTotal'));
    }
}
