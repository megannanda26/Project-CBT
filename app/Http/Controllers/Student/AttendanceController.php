<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Tampilkan rekapitulasi kehadiran siswa pada seluruh ekskul yang diikutinya.
     */
    public function index(Request $request): View
    {
        $student = auth()->user()->student;

        if (! $student) {
            return view('student.attendances.index', [
                'student' => null,
                'enrolledExtracurriculars' => collect(),
                'selectedExtracurricularId' => null,
                'attendances' => collect(),
                'summary' => [
                    'total' => 0,
                    'hadir' => 0,
                    'izin' => 0,
                    'sakit' => 0,
                    'alpa' => 0,
                    'percentage' => 0,
                ],
            ]);
        }

        $enrolledExtracurriculars = $student->extracurriculars()
            ->wherePivot('registration_status', 'accepted')
            ->orderBy('name')
            ->get();

        $requestedExtracurricularId = $request->integer('extracurricular_id') ?: null;
        $selectedExtracurricularId = $enrolledExtracurriculars->contains('id', $requestedExtracurricularId)
            ? $requestedExtracurricularId
            : null;

        $baseQuery = Attendance::where('student_id', $student->id)
            ->when($selectedExtracurricularId !== null, function ($query) use ($selectedExtracurricularId): void {
                $query->whereHas('activity', function ($aq) use ($selectedExtracurricularId): void {
                    $aq->where('extracurricular_id', $selectedExtracurricularId);
                });
            });

        $allAttendances = (clone $baseQuery)->get();

        $attendances = (clone $baseQuery)
            ->with(['activity.extracurricular'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = $allAttendances->count();
        $hadir = $allAttendances->where('status', 'hadir')->count();

        $summary = [
            'total' => $total,
            'hadir' => $hadir,
            'izin' => $allAttendances->where('status', 'izin')->count(),
            'sakit' => $allAttendances->where('status', 'sakit')->count(),
            'alpa' => $allAttendances->where('status', 'alpa')->count(),
            'percentage' => $total > 0 ? round(($hadir / $total) * 100) : 0,
        ];

        return view('student.attendances.index', compact(
            'student',
            'enrolledExtracurriculars',
            'selectedExtracurricularId',
            'attendances',
            'summary'
        ));
    }
}
