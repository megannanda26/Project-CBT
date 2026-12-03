<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExtracurricularDeleteTriggerTest extends TestCase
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

    private function makeStudent(string $nis, string $status, ?Extracurricular $extracurricular = null): Student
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

        return $student;
    }

    public function test_legacy_trigger_is_removed_and_pivot_cascade_is_used(): void
    {
        $exists = DB::table('information_schema.triggers')
            ->where('TRIGGER_SCHEMA', DB::getDatabaseName())
            ->where('TRIGGER_NAME', 'extracurriculars_before_delete')
            ->exists();

        $this->assertFalse($exists);
    }

    public function test_deleting_extracurricular_removes_its_enrollments(): void
    {
        $extracurricular = $this->makeExtracurricular('Badminton');
        $student = $this->makeStudent('1001', 'accepted', $extracurricular);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $extracurricular))
            ->assertRedirect(route('admin.extracurriculars.index'));

        $this->assertDatabaseMissing('extracurricular_student', [
            'student_id' => $student->id,
            'extracurricular_id' => $extracurricular->id,
        ]);
    }

    public function test_deleting_extracurricular_does_not_affect_other_extracurricular_enrollments(): void
    {
        $deleted = $this->makeExtracurricular('Badminton');
        $kept = $this->makeExtracurricular('Volly');

        $student = $this->makeStudent('1003', 'accepted', $deleted);
        ExtracurricularStudent::create([
            'student_id' => $student->id,
            'extracurricular_id' => $kept->id,
            'registration_status' => 'accepted',
            'registered_at' => now(),
        ]);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $deleted));

        $this->assertDatabaseMissing('extracurricular_student', [
            'student_id' => $student->id,
            'extracurricular_id' => $deleted->id,
        ]);
        $this->assertDatabaseHas('extracurricular_student', [
            'student_id' => $student->id,
            'extracurricular_id' => $kept->id,
            'registration_status' => 'accepted',
        ]);
    }

    public function test_deleting_extracurricular_cascades_activities_and_attendances(): void
    {
        $extracurricular = $this->makeExtracurricular('Futsal');
        $student = $this->makeStudent('1005', 'accepted', $extracurricular);

        $activity = Activity::create([
            'extracurricular_id' => $extracurricular->id,
            'title' => 'Latihan Perdana',
            'activity_date' => now()->toDateString(),
        ]);

        Attendance::create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $extracurricular));

        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
        $this->assertDatabaseMissing('attendances', ['activity_id' => $activity->id]);
    }
}
