<?php

namespace App\Http\Controllers\Instructor;

use App\Exports\AttendancesExport;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceController extends Controller
{
    /**
     * Tampilkan lembar presensi pertemuan untuk siswa yang aktif di ekskul tersebut.
     */
    public function show(Request $request, Activity $activity): View
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Anda tidak memiliki hak untuk mengelola presensi kegiatan ini.');
        }

        // Ambil seluruh siswa yang telah disetujui (accepted) di ekskul ini
        $students = Student::whereHas('extracurriculars', function ($query) use ($activity): void {
            $query->where('extracurriculars.id', $activity->extracurricular_id)
                ->where('extracurricular_student.registration_status', 'accepted');
        })
            ->orderBy('full_name')
            ->get();

        $gradeClasses = $students->pluck('grade_class')
            ->filter(fn (?string $grade): bool => filled($grade) && $grade !== '-')
            ->unique()
            ->sort()
            ->values();

        // Ambil data presensi yang sudah tersimpan sebelumnya (jika ada)
        $attendances = $activity->attendances->keyBy('student_id');

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'grade_class' => trim((string) $request->query('grade_class', '')),
            'gender' => in_array($request->query('gender'), ['L', 'P'], true) ? $request->query('gender') : '',
            'status' => in_array($request->query('status'), ['hadir', 'izin', 'sakit', 'alpa'], true) ? $request->query('status') : '',
        ];

        return view('instructor.attendances.show', compact('activity', 'students', 'attendances', 'gradeClasses', 'filters'));
    }

    /**
     * Simpan atau perbarui data presensi siswa.
     */
    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $inputAttendances = $request->input('attendances', []);

        foreach ($inputAttendances as $studentId => $data) {
            $status = in_array($data['status'] ?? '', ['hadir', 'izin', 'sakit', 'alpa'], true)
                ? $data['status']
                : 'hadir';

            Attendance::updateOrCreate(
                [
                    'activity_id' => $activity->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => $status,
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('instructor.activities.index')
            ->with('success', 'Presensi pertemuan "'.$activity->title.'" berhasil disimpan!');
    }

    /**
     * Ekspor data presensi pertemuan ke Excel.
     */
    public function export(Activity $activity): BinaryFileResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $filename = 'Presensi-'.Str::slug($activity->title).'-'.date('Ymd').'.xlsx';

        return Excel::download(new AttendancesExport($activity), $filename);
    }
}
