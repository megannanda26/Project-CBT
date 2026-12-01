<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class RegistrationController extends Controller
{
    /**
     * Tampilkan daftar pengajuan pendaftaran ekskul oleh siswa.
     */
    public function index(Request $request): View
    {
        $status = in_array($request->get('status'), ['pending', 'accepted', 'rejected'], true)
            ? $request->get('status')
            : null;

        // Hitung statistik ringkas untuk filter badge
        $counts = [
            'all' => Student::whereNotNull('extracurricular_id')->count(),
            'pending' => Student::where('registration_status', 'pending')->whereNotNull('extracurricular_id')->count(),
            'accepted' => Student::where('registration_status', 'accepted')->whereNotNull('extracurricular_id')->count(),
            'rejected' => Student::where('registration_status', 'rejected')->whereNotNull('extracurricular_id')->count(),
            'exit_request' => Student::where('registration_status', 'exit_request')->whereNotNull('extracurricular_id')->count(),
        ];

        $extracurriculars = Extracurricular::orderBy('name')->get(['id', 'name']);

        return view('admin.registrations.index', compact('status', 'counts', 'extracurriculars'));
    }

    /**
     * Sumber data server-side untuk tabel pendaftaran siswa.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Student::query()
            ->whereNotNull('extracurricular_id')
            ->with(['extracurricular', 'user']);

        if (in_array($request->input('status'), ['pending', 'accepted', 'rejected', 'exit_request'], true)) {
            $query->where('registration_status', $request->input('status'));
        }

        if ($request->filled('extracurricular_id')) {
            $query->where('extracurricular_id', (int) $request->input('extracurricular_id'));
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('student_data', fn (Student $student) => view('admin.registrations.partials.student', compact('student'))->render())
            ->addColumn('extracurricular_data', fn (Student $student) => view('admin.registrations.partials.extracurricular', compact('student'))->render())
            ->addColumn('registered_at_formatted', fn (Student $student) => $student->registered_at ? $student->registered_at->format('d M Y, H:i') : '-')
            ->addColumn('status_badge', fn (Student $student) => view('admin.registrations.partials.status', compact('student'))->render())
            ->addColumn('action', fn (Student $student) => view('admin.registrations.partials.actions', compact('student'))->render())
            ->rawColumns(['student_data', 'extracurricular_data', 'status_badge', 'action'])
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');

                if (blank($search)) {
                    return;
                }

                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('grade_class', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('email', 'like', "%{$search}%"))
                        ->orWhereHas('extracurricular', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->toJson();
    }

    /**
     * Setujui pendaftaran siswa (status: accepted).
     */
    public function approve(Student $student): RedirectResponse
    {
        if ($student->registration_status === 'exit_request') {
            $ekskulName = $student->extracurricular->name ?? '';

            $student->update([
                'extracurricular_id' => null,
                'registration_status' => 'pending',
                'registered_at' => null,
            ]);

            return back()->with('success', 'Pengajuan keluar '.$student->full_name.' dari ekstrakurikuler '.$ekskulName.' disetujui. Siswa telah keluar.');
        }

        $student->update([
            'registration_status' => 'accepted',
        ]);

        return back()->with('success', 'Pendaftaran '.$student->full_name.' di ekstrakurikuler '.($student->extracurricular->name ?? '').' berhasil disetujui!');
    }

    /**
     * Tolak pendaftaran siswa (status: rejected).
     */
    public function reject(Student $student): RedirectResponse
    {
        if ($student->registration_status === 'exit_request') {
            $student->update([
                'registration_status' => 'accepted',
            ]);

            return back()->with('success', 'Pengajuan keluar '.$student->full_name.' ditolak. Siswa tetap aktif di ekstrakurikuler.');
        }

        $student->update([
            'registration_status' => 'rejected',
        ]);

        return back()->with('success', 'Pendaftaran '.$student->full_name.' telah ditolak.');
    }
}
