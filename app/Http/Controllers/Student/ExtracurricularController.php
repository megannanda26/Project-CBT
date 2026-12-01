<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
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

        $extracurriculars = Extracurricular::with('instructor')
            ->withCount('students')
            ->when($selectedCategory !== null, function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->get();

        $student = Auth::user()?->student;

        return view('student.extracurriculars.index', compact(
            'extracurriculars',
            'student',
            'categories',
            'selectedCategory'
        ));
    }

    /**
     * Pengajuan pendaftaran siswa ke suatu ekstrakurikuler.
     */
    public function apply(Extracurricular $extracurricular): RedirectResponse
    {
        $user = Auth::user();

        // Ambil profil data siswa, atau buat otomatis jika belum ada
        $student = $user->student ?? Student::create([
            'user_id' => $user->id,
            'nis' => 'NIS-'.str_pad($user->id, 5, '0', STR_PAD_LEFT),
            'full_name' => $user->name,
            'grade_class' => 'XI',
            'gender' => 'L',
        ]);

        // Cek jika siswa sudah terdaftar dan diterima di suatu ekskul
        if ($student->registration_status === 'accepted' && $student->extracurricular_id) {
            return back()->with('error', 'Anda sudah aktif terdaftar di ekstrakurikuler '.$student->extracurricular->name.'.');
        }

        // Update pilihan ekskul dan set status menjadi pending
        $student->update([
            'extracurricular_id' => $extracurricular->id,
            'registration_status' => 'pending',
            'registered_at' => now(),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Pendaftaran ke ekskul '.$extracurricular->name.' berhasil diajukan! Menunggu persetujuan pembina/admin.');
    }

    /**
     * Ajukan permintaan keluar dari ekstrakurikuler yang sedang diikuti.
     */
    public function requestLeave(): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student;

        if (! $student || $student->registration_status !== 'accepted' || ! $student->extracurricular_id) {
            return back()->with('error', 'Anda tidak sedang aktif terdaftar di ekstrakurikuler mana pun.');
        }

        $student->update([
            'registration_status' => 'exit_request',
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Pengajuan keluar dari ekskul '.$student->extracurricular->name.' berhasil diajukan! Menunggu persetujuan pembina/admin.');
    }

    /**
     * Batalkan pendaftaran yang masih berstatus pending.
     */
    public function cancel(): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student;

        if ($student && $student->registration_status === 'pending') {
            $student->update([
                'extracurricular_id' => null,
                'registration_status' => 'pending',
                'registered_at' => null,
            ]);

            return back()->with('success', 'Pengajuan pendaftaran berhasil dibatalkan.');
        }

        return back()->with('error', 'Tidak ada pengajuan yang dapat dibatalkan.');
    }
}
