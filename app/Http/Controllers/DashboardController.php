<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk role Admin.
     */
    public function admin(): View
    {
        $totalExtracurriculars = Extracurricular::count();
        $totalStudents = Student::count();
        $totalInstructors = User::where('role', 'instructor')->count();
        $totalAchievements = Achievement::count();

        $studentsPerExtracurricular = Extracurricular::query()
            ->withCount([
                'students' => fn ($query) => $query->where('extracurricular_student.registration_status', 'accepted'),
            ])
            ->orderByDesc('students_count')
            ->orderBy('name')
            ->get(['id', 'name']);

        $registrationStatusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'exit_request' => 'Mengajukan Keluar',
        ];

        $registrationStatusCounts = ExtracurricularStudent::query()
            ->selectRaw('registration_status, COUNT(*) as total')
            ->groupBy('registration_status')
            ->pluck('total', 'registration_status');

        $chartData = [
            'studentsPerExtracurricular' => [
                'labels' => $studentsPerExtracurricular->pluck('name')->all(),
                'values' => $studentsPerExtracurricular->pluck('students_count')->all(),
            ],
            'registrationStatus' => [
                'labels' => array_values($registrationStatusLabels),
                'values' => collect(array_keys($registrationStatusLabels))
                    ->map(fn (string $status): int => (int) ($registrationStatusCounts[$status] ?? 0))
                    ->all(),
            ],
        ];

        return view('admin.dashboard', compact(
            'totalExtracurriculars',
            'totalStudents',
            'totalInstructors',
            'totalAchievements',
            'chartData'
        ));
    }

    /**
     * Dashboard untuk role Instructor (Pembina).
     */
    public function instructor(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $extracurriculars = $user->extracurriculars()
            ->withCount([
                'students' => fn ($query) => $query->where('extracurricular_student.registration_status', 'accepted'),
                'activities',
            ])
            ->get();

        return view('instructor.dashboard', compact('user', 'extracurriculars'));
    }

    /**
     * Dashboard untuk role Student (Siswa).
     */
    public function student(): View
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)
            ->with('enrollments.extracurricular')
            ->first();

        if ($student) {
            $student->enrollMandatoryPramuka();
            $student->load('enrollments.extracurricular');
        }

        $checklist = $student ? $student->mandatoryChecklist() : [];

        return view('student.dashboard', compact('student', 'checklist'));
    }
}
