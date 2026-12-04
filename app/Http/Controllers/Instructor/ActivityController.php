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
     * Tampilkan seluruh kegiatan/pertemuan dari ekskul yang dibina (HTML & server-side DataTables JSON).
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = auth()->user();

        if ($request->ajax() || $request->wantsJson()) {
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
                ->addColumn('activity_date_formatted', fn (Activity $activity): string => $activity->activity_date ? $activity->activity_date->format('d M Y') : '-')
                ->addColumn('extracurricular_badge', function (Activity $activity): string {
                    return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">'
                        .e($activity->extracurricular->name ?? '-')
                        .'</span>';
                })
                ->addColumn('title_with_description', function (Activity $activity): string {
                    return '<div class="font-bold text-slate-800">'.e($activity->title).'</div>'
                        .'<div class="text-xs text-slate-500 line-clamp-1 mt-0.5">'.e($activity->description ?? '-').'</div>';
                })
                ->addColumn('rekap', function (Activity $activity): string {
                    $attendanceCount = $activity->attendances_count ?? $activity->attendances->count();

                    if ($attendanceCount <= 0) {
                        return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Belum Diabsen</span>';
                    }

                    $hadir = $activity->attendances->where('status', 'hadir')->count();
                    $izin = $activity->attendances->where('status', 'izin')->count();
                    $sakit = $activity->attendances->where('status', 'sakit')->count();
                    $alpa = $activity->attendances->where('status', 'alpa')->count();

                    return '<div class="flex flex-wrap items-center justify-center gap-1">'
                        .'<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">'.$hadir.' Hadir</span>'
                        .'<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">'.$izin.' Izin</span>'
                        .'<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">'.$sakit.' Sakit</span>'
                        .'<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">'.$alpa.' Alpa</span>'
                        .'</div>';
                })
                ->addColumn('export', function (Activity $activity): string {
                    return '<a href="'.route('instructor.attendances.export', $activity->id).'" '
                        .'class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors">'
                        .'<svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>'
                        .'Export</a>';
                })
                ->addColumn('action', function (Activity $activity): string {
                    $btnPresensi = '<a href="'.route('instructor.attendances.show', $activity->id).'" '
                        .'class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white transition-colors shadow-sm">Presensi</a>';

                    $btnEdit = '<a href="'.route('instructor.activities.edit', $activity->id).'" '
                        .'class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 transition-colors">Edit</a>';

                    $confirmMsg = e('Apakah Anda yakin ingin menghapus pertemuan "'.$activity->title.'"? Seluruh data presensi pertemuan ini akan ikut terhapus.');

                    $btnDelete = '<form action="'.route('instructor.activities.destroy', $activity->id).'" method="POST" '
                        .'data-confirm="'.$confirmMsg.'" data-confirm-title="Hapus Pertemuan?" data-confirm-button="Ya, Hapus" data-confirm-variant="danger" class="inline">'
                        .csrf_field().method_field('DELETE')
                        .'<button type="submit" class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 transition-colors cursor-pointer">Hapus</button>'
                        .'</form>';

                    return '<div class="flex items-center justify-center space-x-2">'.$btnPresensi.$btnEdit.$btnDelete.'</div>';
                })
                ->rawColumns(['extracurricular_badge', 'title_with_description', 'rekap', 'export', 'action'])
                ->filter(function ($query) use ($request): void {
                    $search = $request->input('search.value');

                    if (blank($search)) {
                        return;
                    }

                    $query->where(function ($q) use ($search): void {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhereHas('extracurricular', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                    });
                })
                ->toJson();
        }

        $extracurriculars = $user->extracurriculars()->orderBy('name')->get(['id', 'name']);

        return view('instructor.activities.index', compact('extracurriculars'));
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
