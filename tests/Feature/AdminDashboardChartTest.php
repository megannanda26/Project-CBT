<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardChartTest extends TestCase
{
    use RefreshDatabase;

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

    private function makeStudent(string $nis, string $status, ?Extracurricular $extracurricular = null): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $student = Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => 'Siswa '.$nis,
            'grade_class' => 'XI RPL 1',
            'gender' => 'L',
        ]);

        if ($extracurricular) {
            ExtracurricularStudent::create([
                'student_id' => $student->id,
                'extracurricular_id' => $extracurricular->id,
                'registration_status' => $status,
                'registered_at' => now(),
            ]);
        }
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        foreach (['instructor', 'student'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('admin.dashboard'))
                ->assertForbidden();
        }
    }

    public function test_admin_dashboard_renders_chart_canvases(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('students-per-extracurricular-chart')
            ->assertSee('registration-status-chart');
    }

    public function test_students_per_extracurricular_chart_counts_only_accepted_students(): void
    {
        $badminton = $this->makeExtracurricular('Badminton');
        $basket = $this->makeExtracurricular('Basket');

        $this->makeStudent('001', 'accepted', $badminton);
        $this->makeStudent('002', 'accepted', $badminton);
        $this->makeStudent('003', 'pending', $badminton);
        $this->makeStudent('004', 'exit_request', $badminton);
        $this->makeStudent('005', 'accepted', $basket);
        $this->makeStudent('006', 'rejected', $basket);

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('chartData', function (array $chartData) use ($badminton): bool {
                $studentsPerExtracurricular = $chartData['studentsPerExtracurricular'];

                return $studentsPerExtracurricular['labels'] === [$badminton->name, 'Basket']
                    && $studentsPerExtracurricular['values'] === [2, 1];
            });
    }

    public function test_registration_status_chart_maps_every_status(): void
    {
        $basket = $this->makeExtracurricular('Basket');
        $volly = $this->makeExtracurricular('Volly');

        $this->makeStudent('001', 'accepted', $volly);
        $this->makeStudent('002', 'pending', $basket);
        $this->makeStudent('003', 'rejected', $basket);
        $this->makeStudent('004', 'exit_request', $volly);

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('chartData', function (array $chartData): bool {
                $registrationStatus = $chartData['registrationStatus'];

                return $registrationStatus['labels'] === [
                    'Menunggu Verifikasi',
                    'Diterima',
                    'Ditolak',
                    'Mengajukan Keluar',
                ] && $registrationStatus['values'] === [1, 1, 1, 1];
            });
    }
}
