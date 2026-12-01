<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Tampilkan rekapitulasi kehadiran siswa pada ekskul yang diikutinya.
     */
    public function index(): View
    {
        $student = auth()->user()->student;

        if (!$student) {
            return view('student.attendances.index', [
                'student' => null,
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

        $allAttendances = Attendance::where('student_id', $student->id)->get();

        $attendances = Attendance::where('student_id', $student->id)
            ->with(['activity.extracurricular'])
            ->latest()
            ->paginate(10);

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

        return view('student.attendances.index', compact('student', 'attendances', 'summary'));
    }
}
