@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.achievements.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Prestasi
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Edit Prestasi Kejuaraan</h1>
        <p class="text-sm text-slate-600 mt-1">Perbarui rincian kejuaraan atau capaian penghargaan.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.achievements.update', $achievement->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Pilihan Ekskul --}}
            <div>
                <label for="extracurricular_id" class="block text-sm font-semibold text-slate-700">Ekstrakurikuler <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <select name="extracurricular_id" id="extracurricular_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
                        @foreach ($extracurriculars as $ekskul)
                            <option value="{{ $ekskul->id }}" {{ old('extracurricular_id', $achievement->extracurricular_id) == $ekskul->id ? 'selected' : '' }}>
                                {{ $ekskul->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('extracurricular_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Kejuaraan --}}
            <div>
                <label for="event_name" class="block text-sm font-semibold text-slate-700">Nama Kejuaraan / Perlombaan <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="text" name="event_name" id="event_name" value="{{ old('event_name', $achievement->event_name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('event_name') border-rose-500 @enderror">
                </div>
                @error('event_name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Tingkat Lomba --}}
                <div>
                    <label for="level" class="block text-sm font-semibold text-slate-700">Tingkat Perlombaan <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <select name="level" id="level" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
                            @foreach (['Sekolah', 'Kecamatan', 'Kota/Kabupaten', 'Provinsi', 'Nasional', 'Internasional'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('level', $achievement->level) == $lvl ? 'selected' : '' }}>
                                    {{ $lvl }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Peringkat / Juara --}}
                <div>
                    <label for="rank" class="block text-sm font-semibold text-slate-700">Peringkat / Capaian <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <input type="text" name="rank" id="rank" value="{{ old('rank', $achievement->rank) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('rank') border-rose-500 @enderror">
                    </div>
                    @error('rank')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tanggal Diraih --}}
            <div>
                <label for="achieved_date" class="block text-sm font-semibold text-slate-700">Tanggal Diraih <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="date" name="achieved_date" id="achieved_date" value="{{ old('achieved_date', $achievement->achieved_date ? $achievement->achieved_date->format('Y-m-d') : '') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('achieved_date') border-rose-500 @enderror">
                </div>
                @error('achieved_date')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi / Keterangan --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Catatan / Rincian Penghargaan</label>
                <div class="mt-1.5">
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('description', $achievement->description) }}</textarea>
                </div>
            </div>

            {{-- Siswa yang Terlibat --}}
            <x-student-multi-select
                :students="$students"
                :selectedIds="old('student_ids', $achievement->students->pluck('id')->all())"
            />

            {{-- Foto Piagam / Dokumentasi --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700">Foto Piagam / Dokumentasi Prestasi</label>
                <div class="mt-1.5 space-y-3">

                    {{-- Gambar yang sudah ada --}}
                    @if ($achievement->image)
                        <div class="flex items-start gap-4 p-3 bg-slate-50 rounded-xl border border-slate-200" id="existing-image-box">
                            <img src="{{ Storage::url($achievement->image) }}" alt="Gambar saat ini"
                                class="h-24 w-24 object-cover rounded-lg border border-slate-200 flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-slate-600 mb-2">Gambar saat ini:</p>
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="remove_image" id="remove_image" value="1"
                                        class="w-4 h-4 rounded border-slate-300 text-rose-500 focus:ring-rose-400">
                                    <span class="text-sm text-rose-600 font-medium">Hapus gambar ini</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    {{-- Preview gambar baru --}}
                    <div id="image-preview-wrapper" class="hidden">
                        <img id="image-preview" src="#" alt="Preview Gambar Baru"
                            class="h-40 w-full object-cover rounded-xl border border-slate-200">
                    </div>

                    {{-- Drop zone --}}
                    <label for="image"
                        class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50 hover:bg-indigo-50 hover:border-indigo-400 transition-colors group">
                        <svg class="w-8 h-8 text-slate-400 group-hover:text-indigo-500 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span id="image-label-text" class="text-sm text-slate-500 group-hover:text-indigo-600 font-medium">
                            {{ $achievement->image ? 'Ganti dengan gambar baru' : 'Klik untuk pilih gambar' }}
                        </span>
                        <span class="text-xs text-slate-400 mt-1">JPG, JPEG, PNG, WEBP · Maks. 2 MB</span>
                        <input id="image" name="image" type="file" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                    </label>
                </div>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.achievements.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const imageInput = document.getElementById('image');
    const previewWrapper = document.getElementById('image-preview-wrapper');
    const previewImg = document.getElementById('image-preview');
    const labelText = document.getElementById('image-label-text');
    const removeCheckbox = document.getElementById('remove_image');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewWrapper.classList.remove('hidden');
                labelText.textContent = file.name;
            };
            reader.readAsDataURL(file);
            // Batalkan hapus gambar jika pilih gambar baru
            if (removeCheckbox) removeCheckbox.checked = false;
        }
    });
</script>
@endsection
