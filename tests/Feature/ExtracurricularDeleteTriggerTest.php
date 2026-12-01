<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Extracurricular;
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
            'category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);
    }

    private function makeStudent(string $nis, string $status, ?Extracurricular $extracurricular = null): Student
    {
        $user = User::factory()->create(['role' => 'student']);

        return Student::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'full_name' => 'Siswa '.$nis,
            'grade_class' => 'XI RPL 1',
            'gender' => 'L',
            'extracurricular_id' => $extracurricular?->id,
            'registration_status' => $status,
            'registered_at' => $extracurricular ? now() : null,
        ]);
    }

    public function test_trigger_is_registered_on_extracurriculars_table(): void
    {
        $exists = DB::table('information_schema.triggers')
            ->where('TRIGGER_SCHEMA', DB::getDatabaseName())
            ->where('TRIGGER_NAME', 'extracurriculars_before_delete')
            ->exists();

        $this->assertTrue($exists);
    }

    public function test_deleting_extracurricular_resets_enrolled_students_to_pending(): void
    {
        $extracurricular = $this->makeExtracurricular('Badminton');
        $student = $this->makeStudent('1001', 'accepted', $extracurricular);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $extracurricular))
            ->assertRedirect(route('admin.extracurriculars.index'));

        $student->refresh();

        $this->assertSame('pending', $student->registration_status);
        $this->assertNull($student->registered_at);
        $this->assertNull($student->extracurricular_id);
    }

    public function test_deleting_extracurricular_resets_exit_request_students(): void
    {
        $extracurricular = $this->makeExtracurricular('Basket');
        $student = $this->makeStudent('1002', 'exit_request', $extracurricular);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $extracurricular));

        $student->refresh();

        $this->assertSame('pending', $student->registration_status);
        $this->assertNull($student->registered_at);
        $this->assertNull($student->extracurricular_id);
    }

    public function test_deleting_extracurricular_does_not_affect_other_extracurriculars(): void
    {
        $deleted = $this->makeExtracurricular('Badminton');
        $kept = $this->makeExtracurricular('Volly');

        $studentInDeleted = $this->makeStudent('1003', 'accepted', $deleted);
        $studentInKept = $this->makeStudent('1004', 'accepted', $kept);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.extracurriculars.destroy', $deleted));

        $studentInDeleted->refresh();
        $studentInKept->refresh();

        $this->assertSame('pending', $studentInDeleted->registration_status);
        $this->assertSame('accepted', $studentInKept->registration_status);
        $this->assertSame($kept->id, $studentInKept->extracurricular_id);
        $this->assertNotNull($studentInKept->registered_at);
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
