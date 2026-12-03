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
    public function show(Activity $activity): View
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (!in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Anda tidak memiliki hak untuk mengelola presensi kegiatan ini.');
        }

        // Ambil seluruh siswa yang telah disetujui (accepted) di ekskul ini
        $students = Student::whereHas('extracurriculars', function ($query) use ($activity): void {
            $query->where('extracurriculars.id', $activity->extracurricular_id)
                ->where('extracurricular_student.registration_status', 'accepted');
        })
            ->orderBy('full_name')
            ->get();

        // Ambil data presensi yang sudah tersimpan sebelumnya (jika ada)
        $attendances = $activity->attendances->keyBy('student_id');

        return view('instructor.attendances.show', compact('activity', 'students', 'attendances'));
    }

    /**
     * Simpan atau perbarui data presensi siswa.
     */
    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (!in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $inputAttendances = $request->input('attendances', []);

        foreach ($inputAttendances as $studentId => $data) {
            Attendance::updateOrCreate(
                [
                    'activity_id' => $activity->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => $data['status'] ?? 'hadir',
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('instructor.activities.index')
            ->with('success', 'Presensi pertemuan "' . $activity->title . '" berhasil disimpan!');
    }

    /**
     * Ekspor data presensi pertemuan ke Excel.
     */
    public function export(Activity $activity): BinaryFileResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (!in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $filename = 'Presensi-' . Str::slug($activity->title) . '-' . date('Ymd') . '.xlsx';

        return Excel::download(new AttendancesExport($activity), $filename);
    }
}
