<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExtracurricularController extends Controller
{
    /**
     * Tampilkan katalog seluruh ekstrakurikuler yang tersedia untuk siswa.
     */
    public function index(Request $request): View
    {
        $categories = Extracurricular::CATEGORY_OPTIONS;
        $requestedCategory = trim((string) $request->query('category', ''));
        $selectedCategory = in_array($requestedCategory, $categories, true) ? $requestedCategory : null;

        $subCategories = Extracurricular::query()
            ->whereNotNull('sub_category')
            ->where('sub_category', '!=', '')
            ->distinct()
            ->orderBy('sub_category')
            ->pluck('sub_category');

        $requestedSubCategory = trim((string) $request->query('sub_category', ''));
        $selectedSubCategory = $subCategories->contains($requestedSubCategory) ? $requestedSubCategory : null;

        $extracurriculars = Extracurricular::with([
            'instructor',
            'achievements' => fn ($query) => $query->latest('achieved_date'),
        ])
            ->withCount([
                'students' => fn (Builder $q) => $q->where('extracurricular_student.registration_status', 'accepted'),
            ])
            ->when($selectedCategory !== null, function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->when($selectedSubCategory !== null, function (Builder $query) use ($selectedSubCategory): void {
                $query->where('sub_category', $selectedSubCategory);
            })
            ->get();

        $student = Auth::user()?->student;
        $enrollmentsByEkskul = collect();
        $eligibility = [];
        $checklist = [];

        if ($student) {
            $student->enrollMandatoryPramuka();
            $student->load('enrollments.extracurricular');

            $enrollmentsByEkskul = $student->enrollments->keyBy('extracurricular_id');
            $checklist = $student->mandatoryChecklist();

            foreach ($extracurriculars as $ekskul) {
                $eligibility[$ekskul->id] = $student->canApplyTo($ekskul);
            }
        }

        return view('student.extracurriculars.index', compact(
            'extracurriculars',
            'student',
            'categories',
            'selectedCategory',
            'subCategories',
            'selectedSubCategory',
            'enrollmentsByEkskul',
            'eligibility',
            'checklist'
        ));
    }

    /**
     * Pengajuan pendaftaran siswa ke suatu ekstrakurikuler sesuai aturan kategori wajib.
     */
    public function apply(Request $request, Extracurricular $extracurricular): RedirectResponse
    {
        $validated = $request->validate([
            'registration_reason' => ['required', 'string', 'max:500'],
        ], [
            'registration_reason.required' => 'Alasan mendaftar ekstrakurikuler wajib diisi.',
            'registration_reason.max' => 'Alasan mendaftar maksimal 500 karakter.',
        ]);

        $user = Auth::user();

        // Ambil profil data siswa, atau buat otomatis jika belum ada
        $student = $user->student ?? Student::create([
            'user_id' => $user->id,
            'nis' => 'NIS-'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT),
            'full_name' => $user->name,
            'grade_class' => '-',
            'gender' => 'L',
        ]);

        $student->load('enrollments.extracurricular');
        $eligibility = $student->canApplyTo($extracurricular);

        if (! $eligibility['allowed']) {
            return back()->with('error', $eligibility['reason']);
        }

        $isMandatoryGradeTenPramuka = $extracurricular->isPramuka() && $student->gradeLevel() === 10;
        $status = $isMandatoryGradeTenPramuka ? 'accepted' : 'pending';

        ExtracurricularStudent::updateOrCreate(
            [
                'student_id' => $student->id,
                'extracurricular_id' => $extracurricular->id,
            ],
            [
                'registration_status' => $status,
                'registration_reason' => trim($validated['registration_reason']),
                'exit_reason' => null,
                'registered_at' => now(),
            ]
        );

        if ($isMandatoryGradeTenPramuka) {
            return redirect()->route('student.dashboard')
                ->with('success', 'Anda telah terdaftar otomatis pada ekskul wajib Pramuka!');
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Pendaftaran ke ekskul '.$extracurricular->name.' berhasil diajukan! Menunggu persetujuan pembina/admin.');
    }

    /**
     * Ajukan permintaan keluar dari ekstrakurikuler tertentu yang sedang diikuti.
     */
    public function requestLeave(Request $request, Extracurricular $extracurricular): RedirectResponse
    {
        $validated = $request->validate([
            'exit_reason' => ['required', 'string', 'max:500'],
        ], [
            'exit_reason.required' => 'Alasan mengajukan keluar wajib diisi.',
            'exit_reason.max' => 'Alasan mengajukan keluar maksimal 500 karakter.',
        ]);

        $student = Auth::user()->student;

        if (! $student) {
            return back()->with('error', 'Data profil siswa tidak ditemukan.');
        }

        $enrollment = $student->enrollments()
            ->where('extracurricular_id', $extracurricular->id)
            ->first();

        if (! $enrollment || $enrollment->registration_status !== 'accepted') {
            return back()->with('error', 'Anda tidak sedang aktif terdaftar di ekstrakurikuler '.$extracurricular->name.'.');
        }

        if ($extracurricular->isPramuka() && $student->gradeLevel() === 10) {
            return back()->with('error', 'Ekstrakurikuler Pramuka bersifat wajib bagi siswa kelas X sehingga tidak dapat diajukan keluar.');
        }

        $enrollment->update([
            'registration_status' => 'exit_request',
            'exit_reason' => trim($validated['exit_reason']),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Pengajuan keluar dari ekskul '.$extracurricular->name.' berhasil diajukan! Menunggu persetujuan pembina/admin.');
    }

    /**
     * Batalkan pendaftaran ekskul tertentu yang masih berstatus pending.
     */
    public function cancel(Extracurricular $extracurricular): RedirectResponse
    {
        $student = Auth::user()->student;

        if (! $student) {
            return back()->with('error', 'Tidak ada pengajuan yang dapat dibatalkan.');
        }

        $enrollment = $student->enrollments()
            ->where('extracurricular_id', $extracurricular->id)
            ->where('registration_status', 'pending')
            ->first();

        if ($enrollment) {
            $enrollment->delete();

            return back()->with('success', 'Pengajuan pendaftaran ke '.$extracurricular->name.' berhasil dibatalkan.');
        }

        return back()->with('error', 'Tidak ada pengajuan yang dapat dibatalkan.');
    }
}
