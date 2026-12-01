<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ActivityController extends Controller
{
    /**
     * Tampilkan seluruh kegiatan/pertemuan dari ekskul yang dibina.
     */
    public function index(): View
    {
        $user = auth()->user();

        $extracurriculars = $user->extracurriculars()->orderBy('name')->get(['id', 'name']);

        return view('instructor.activities.index', compact('extracurriculars'));
    }

    /**
     * Sumber data server-side untuk tabel agenda kegiatan & presensi.
     */
    public function data(Request $request): JsonResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id');

        $query = Activity::query()
            ->whereIn('extracurricular_id', $ekskulIds)
            ->with(['extracurricular', 'attendances'])
            ->withCount('attendances');

        if ($request->filled('extracurricular_id')) {
            $query->where('extracurricular_id', (int) $request->input('extracurricular_id'));
        }

        if ($request->input('attendance_status') === 'sudah') {
            $query->has('attendances');
        } elseif ($request->input('attendance_status') === 'belum') {
            $query->doesntHave('attendances');
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('activity_date_formatted', fn (Activity $activity) => $activity->activity_date ? $activity->activity_date->format('d M Y') : '-')
            ->addColumn('extracurricular_badge', fn (Activity $activity) => view('instructor.activities.partials.extracurricular', compact('activity'))->render())
            ->addColumn('title_with_description', fn (Activity $activity) => view('instructor.activities.partials.title', compact('activity'))->render())
            ->addColumn('rekap', fn (Activity $activity) => view('instructor.activities.partials.rekap', compact('activity'))->render())
            ->addColumn('export', fn (Activity $activity) => view('instructor.activities.partials.export', compact('activity'))->render())
            ->addColumn('action', fn (Activity $activity) => view('instructor.activities.partials.actions', compact('activity'))->render())
            ->rawColumns(['extracurricular_badge', 'title_with_description', 'rekap', 'export', 'action'])
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');

                if (blank($search)) {
                    return;
                }

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('extracurricular', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->toJson();
    }

    /**
     * Tampilkan form pembuatan pertemuan baru.
     */
    public function create(): View|RedirectResponse
    {
        $user = auth()->user();
        $extracurriculars = $user->extracurriculars;

        if ($extracurriculars->isEmpty()) {
            return redirect()->route('instructor.dashboard')
                ->with('error', 'Anda belum ditugaskan sebagai pembina di ekskul mana pun.');
        }

        return view('instructor.activities.create', compact('extracurriculars'));
    }

    /**
     * Simpan pertemuan baru dan langsung arahkan ke lembar presensi.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        $validated = $request->validate([
            'extracurricular_id' => ['required', 'in:'.implode(',', $ekskulIds)],
            'title' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ], [
            'extracurricular_id.required' => 'Pilih salah satu ekstrakurikuler.',
            'extracurricular_id.in' => 'Anda hanya dapat membuat kegiatan untuk ekskul yang Anda bina.',
            'title.required' => 'Judul pertemuan/kegiatan wajib diisi.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
        ]);

        $activity = Activity::create($validated);

        return redirect()->route('instructor.attendances.show', $activity->id)
            ->with('success', 'Pertemuan berhasil dibuat! Silakan lakukan pengisian presensi siswa.');
    }

    /**
     * Tampilkan form edit pertemuan.
     */
    public function edit(Activity $activity): View|RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit kegiatan ini.');
        }

        $extracurriculars = $user->extracurriculars;

        return view('instructor.activities.edit', compact('activity', 'extracurriculars'));
    }

    /**
     * Perbarui data pertemuan.
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'extracurricular_id' => ['required', 'in:'.implode(',', $ekskulIds)],
            'title' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
        ]);

        $activity->update($validated);

        return redirect()->route('instructor.activities.index')
            ->with('success', 'Data pertemuan berhasil diperbarui!');
    }

    /**
     * Hapus pertemuan dan seluruh presensi terkait.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        $user = auth()->user();
        $ekskulIds = $user->extracurriculars()->pluck('id')->toArray();

        if (! in_array($activity->extracurricular_id, $ekskulIds)) {
            abort(403, 'Akses ditolak.');
        }

        $activity->delete();

        return redirect()->route('instructor.activities.index')
            ->with('success', 'Pertemuan berhasil dihapus.');
    }
}
