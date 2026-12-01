<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Extracurricular;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AchievementController extends Controller
{
    /**
     * Tampilkan daftar seluruh prestasi yang diraih ekskul.
     */
    public function index(): View
    {
        $extracurriculars = Extracurricular::orderBy('name')->get(['id', 'name']);

        $levels = Achievement::query()
            ->whereNotNull('level')
            ->where('level', '!=', '')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $ranks = Achievement::query()
            ->whereNotNull('rank')
            ->where('rank', '!=', '')
            ->distinct()
            ->orderBy('rank')
            ->pluck('rank');

        return view('admin.achievements.index', compact('extracurriculars', 'levels', 'ranks'));
    }

    /**
     * Sumber data server-side untuk tabel prestasi.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Achievement::query()->with('extracurricular');

        if ($request->filled('extracurricular_id')) {
            $query->where('extracurricular_id', (int) $request->input('extracurricular_id'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('rank')) {
            $query->where('rank', $request->input('rank'));
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('achieved_date_formatted', fn (Achievement $achievement) => $achievement->achieved_date ? $achievement->achieved_date->format('d M Y') : '-')
            ->addColumn('extracurricular_badge', fn (Achievement $achievement) => view('admin.achievements.partials.extracurricular', compact('achievement'))->render())
            ->addColumn('event_with_description', fn (Achievement $achievement) => view('admin.achievements.partials.event', compact('achievement'))->render())
            ->addColumn('level_badge', fn (Achievement $achievement) => view('admin.achievements.partials.level', compact('achievement'))->render())
            ->addColumn('rank_badge', fn (Achievement $achievement) => view('admin.achievements.partials.rank', compact('achievement'))->render())
            ->addColumn('action', fn (Achievement $achievement) => view('admin.achievements.partials.actions', compact('achievement'))->render())
            ->rawColumns(['extracurricular_badge', 'event_with_description', 'level_badge', 'rank_badge', 'action'])
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');

                if (blank($search)) {
                    return;
                }

                $query->where(function ($q) use ($search) {
                    $q->where('event_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('level', 'like', "%{$search}%")
                        ->orWhere('rank', 'like', "%{$search}%")
                        ->orWhereHas('extracurricular', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->toJson();
    }

    /**
     * Tampilkan form penambahan prestasi baru.
     */
    public function create(): View
    {
        $extracurriculars = Extracurricular::orderBy('name')->get();

        return view('admin.achievements.create', compact('extracurriculars'));
    }

    /**
     * Simpan data prestasi baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'extracurricular_id' => ['required', 'exists:extracurriculars,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:Sekolah,Kecamatan,Kota/Kabupaten,Provinsi,Nasional,Internasional'],
            'rank' => ['required', 'string', 'max:100'],
            'achieved_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'extracurricular_id.required' => 'Pilih salah satu ekstrakurikuler.',
            'event_name.required' => 'Nama kejuaraan/lomba wajib diisi.',
            'level.required' => 'Tingkat perlombaan wajib dipilih.',
            'rank.required' => 'Peringkat/capaian juara wajib diisi.',
            'achieved_date.required' => 'Tanggal diraih wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        Achievement::create($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi '.$validated['event_name'].' berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit prestasi.
     */
    public function edit(Achievement $achievement): View
    {
        $extracurriculars = Extracurricular::orderBy('name')->get();

        return view('admin.achievements.edit', compact('achievement', 'extracurriculars'));
    }

    /**
     * Perbarui data prestasi di database.
     */
    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $request->validate([
            'extracurricular_id' => ['required', 'exists:extracurriculars,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:Sekolah,Kecamatan,Kota/Kabupaten,Provinsi,Nasional,Internasional'],
            'rank' => ['required', 'string', 'max:100'],
            'achieved_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'event_name.required' => 'Nama kejuaraan wajib diisi.',
            'rank.required' => 'Peringkat juara wajib diisi.',
            'achieved_date.required' => 'Tanggal diraih wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($achievement->image) {
                Storage::disk('public')->delete($achievement->image);
            }
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        // Hapus gambar jika checkbox "hapus gambar" dicentang
        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            if ($achievement->image) {
                Storage::disk('public')->delete($achievement->image);
            }
            $validated['image'] = null;
        }

        $achievement->update($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Data prestasi berhasil diperbarui!');
    }

    /**
     * Hapus data prestasi.
     */
    public function destroy(Achievement $achievement): RedirectResponse
    {
        $eventName = $achievement->event_name;

        if ($achievement->image) {
            Storage::disk('public')->delete($achievement->image);
        }

        $achievement->delete();

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi '.$eventName.' berhasil dihapus.');
    }
}
