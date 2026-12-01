<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ExtracurricularController extends Controller
{
    /**
     * Tampilkan daftar seluruh ekstrakurikuler.
     */
    public function index(): View
    {
        $categories = Extracurricular::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $schedules = Extracurricular::query()
            ->whereNotNull('schedule')
            ->where('schedule', '!=', '')
            ->distinct()
            ->orderBy('schedule')
            ->pluck('schedule');

        $instructors = User::where('role', 'instructor')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.extracurriculars.index', compact('categories', 'schedules', 'instructors'));
    }

    /**
     * Sumber data server-side untuk tabel ekstrakurikuler.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Extracurricular::query()
            ->with('instructor')
            ->withCount('students');

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('schedule')) {
            $query->where('schedule', $request->input('schedule'));
        }

        if ($request->filled('instructor_id')) {
            $query->where('user_id', (int) $request->input('instructor_id'));
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('name_with_description', fn (Extracurricular $extracurricular) => view('admin.extracurriculars.partials.name', compact('extracurricular'))->render())
            ->addColumn('category_badge', fn (Extracurricular $extracurricular) => view('admin.extracurriculars.partials.category', compact('extracurricular'))->render())
            ->addColumn('instructor_badge', fn (Extracurricular $extracurricular) => view('admin.extracurriculars.partials.instructor', compact('extracurricular'))->render())
            ->addColumn('students_total', fn (Extracurricular $extracurricular) => view('admin.extracurriculars.partials.students', compact('extracurricular'))->render())
            ->addColumn('action', fn (Extracurricular $extracurricular) => view('admin.extracurriculars.partials.actions', compact('extracurricular'))->render())
            ->rawColumns(['name_with_description', 'category_badge', 'instructor_badge', 'students_total', 'action'])
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');

                if (blank($search)) {
                    return;
                }

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('schedule', 'like', "%{$search}%")
                        ->orWhereHas('instructor', fn ($iq) => $iq->where('name', 'like', "%{$search}%"));
                });
            })
            ->toJson();
    }

    /**
     * Tampilkan form penambahan ekstrakurikuler baru.
     */
    public function create(): View
    {
        $instructors = User::where('role', 'instructor')
            ->orderBy('name')
            ->get();

        return view('admin.extracurriculars.create', compact('instructors'));
    }

    /**
     * Simpan data ekstrakurikuler baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateExtracurricular($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('extracurriculars', 'public');
        }

        Extracurricular::create($validated);

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Ekstrakurikuler '.$validated['name'].' berhasil ditambahkan!');
    }

    /**
     * Tampilkan form untuk mengedit data ekstrakurikuler.
     */
    public function edit(Extracurricular $extracurricular): View
    {
        $instructors = User::where('role', 'instructor')
            ->orderBy('name')
            ->get();

        return view('admin.extracurriculars.edit', compact('extracurricular', 'instructors'));
    }

    /**
     * Perbarui data ekstrakurikuler di database.
     */
    public function update(Request $request, Extracurricular $extracurricular): RedirectResponse
    {
        $validated = $this->validateExtracurricular($request, $extracurricular->id);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($extracurricular->image) {
                Storage::disk('public')->delete($extracurricular->image);
            }
            $validated['image'] = $request->file('image')->store('extracurriculars', 'public');
        }

        // Hapus gambar jika checkbox "hapus gambar" dicentang
        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            if ($extracurricular->image) {
                Storage::disk('public')->delete($extracurricular->image);
            }
            $validated['image'] = null;
        }

        $extracurricular->update($validated);

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Data ekstrakurikuler berhasil diperbarui!');
    }

    /**
     * Validasi input pembuatan atau pembaruan data ekstrakurikuler.
     *
     * @return array<string, mixed>
     */
    private function validateExtracurricular(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('extracurriculars', 'name')->ignore($ignoreId)],
            'category' => ['required', 'string', Rule::in(Extracurricular::CATEGORY_OPTIONS)],
            'schedule' => ['required', 'string', 'max:255'],
            'user_id' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama ekstrakurikuler wajib diisi.',
            'name.unique' => 'Nama ekstrakurikuler ini sudah digunakan.',
            'category.required' => 'Kategori ekstrakurikuler wajib dipilih.',
            'category.in' => 'Kategori ekstrakurikuler yang dipilih tidak valid.',
            'schedule.required' => 'Jadwal rutin kegiatan wajib diisi.',
            'user_id.exists' => 'Pembina yang dipilih tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /**
     * Hapus data ekstrakurikuler.
     */
    public function destroy(Extracurricular $extracurricular): RedirectResponse
    {
        $name = $extracurricular->name;

        if ($extracurricular->image) {
            Storage::disk('public')->delete($extracurricular->image);
        }

        $extracurricular->delete();

        return redirect()->route('admin.extracurriculars.index')
            ->with('success', 'Ekstrakurikuler '.$name.' berhasil dihapus.');
    }
}
