@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.extracurriculars.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Ekskul
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Edit Ekstrakurikuler: {{ $extracurricular->name }}</h1>
        <p class="text-sm text-slate-600 mt-1">Perbarui data nama, jadwal rutin, atau guru pembina.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.extracurriculars.update', $extracurricular->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Ekskul --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Ekstrakurikuler <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="text" name="name" id="name" value="{{ old('name', $extracurricular->name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('name') border-rose-500 @enderror">
                </div>
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori Ekskul --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700">Kategori Utama <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        @php
                            $categoryOptions = \App\Models\Extracurricular::CATEGORY_OPTIONS;
                            $selectedCategory = old('category', $extracurricular->category);

                            if ($selectedCategory && ! in_array($selectedCategory, $categoryOptions, true)) {
                                $categoryOptions[] = $selectedCategory;
                            }
                        @endphp
                        <select name="category" id="category" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white @error('category') border-rose-500 @enderror">
                            <option value="" disabled @selected($selectedCategory === null || $selectedCategory === '')>-- Pilih Kategori Utama --</option>
                            @foreach ($categoryOptions as $categoryOption)
                                <option value="{{ $categoryOption }}" @selected($selectedCategory === $categoryOption)>
                                    {{ $categoryOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sub_category" class="block text-sm font-semibold text-slate-700">Sub-Kategori <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                    <div class="mt-1.5">
                        @php
                            $subCategoryOptions = \App\Models\Extracurricular::SUB_CATEGORY_OPTIONS;
                            $selectedSubCategory = old('sub_category', $extracurricular->sub_category);

                            if ($selectedSubCategory && ! in_array($selectedSubCategory, $subCategoryOptions, true)) {
                                $subCategoryOptions[] = $selectedSubCategory;
                            }
                        @endphp
                        <select name="sub_category" id="sub_category"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white @error('sub_category') border-rose-500 @enderror">
                            <option value="">-- Tidak Ada / Umum --</option>
                            @foreach ($subCategoryOptions as $subCategoryOption)
                                <option value="{{ $subCategoryOption }}" @selected($selectedSubCategory === $subCategoryOption)>
                                    {{ $subCategoryOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('sub_category')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Jadwal Rutin --}}
            <div>
                <label for="schedule" class="block text-sm font-semibold text-slate-700">Jadwal Rutin Pertemuan <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    @php
                        $scheduleOptions = \App\Models\Extracurricular::SCHEDULE_OPTIONS;
                        $selectedSchedule = old('schedule', $extracurricular->schedule);

                        // Pertahankan nilai lama yang belum ada di daftar opsi.
                        if ($selectedSchedule && ! in_array($selectedSchedule, $scheduleOptions, true)) {
                            $scheduleOptions[] = $selectedSchedule;
                        }
                    @endphp
                    <select name="schedule" id="schedule" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white @error('schedule') border-rose-500 @enderror">
                        <option value="" disabled @selected($selectedSchedule === null || $selectedSchedule === '')>-- Pilih Jadwal Rutin --</option>
                        @foreach ($scheduleOptions as $scheduleOption)
                            <option value="{{ $scheduleOption }}" @selected($selectedSchedule === $scheduleOption)>
                                {{ $scheduleOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('schedule')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Guru Pembina --}}
            <div>
                <label for="user_id" class="block text-sm font-semibold text-slate-700">Guru Pembina (Instructor)</label>
                <div class="mt-1.5">
                    <select name="user_id" id="user_id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
                        <option value="">-- Pilih Guru Pembina (Opsional) --</option>
                        @foreach ($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ old('user_id', $extracurricular->user_id) == $instructor->id ? 'selected' : '' }}>
                                {{ $instructor->name }} ({{ $instructor->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('user_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Kegiatan</label>
                <div class="mt-1.5">
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('description', $extracurricular->description) }}</textarea>
                </div>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gambar Ekskul --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700">Foto / Gambar Ekskul</label>
                <div class="mt-1.5 space-y-3">

                    {{-- Gambar yang sudah ada --}}
                    @if ($extracurricular->image)
                        <div class="flex items-start gap-4 p-3 bg-slate-50 rounded-xl border border-slate-200" id="existing-image-box">
                            <img src="{{ Storage::url($extracurricular->image) }}" alt="Gambar saat ini"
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
                            {{ $extracurricular->image ? 'Ganti dengan gambar baru' : 'Klik untuk pilih gambar' }}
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
                <a href="{{ route('admin.extracurriculars.index') }}"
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
