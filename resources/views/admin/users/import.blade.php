@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Akun
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Import Akun dari File Excel</h1>
        <p class="text-sm text-slate-600 mt-1">Unggah file spreadsheet Excel (.xlsx / .xls / .csv) untuk mendaftarkan akun Siswa atau Instruktur secara massal.</p>
    </div>

    {{-- Flash Notifications --}}
    @if (session('warning'))
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-800">
            <div class="font-bold flex items-center space-x-2 mb-1">
                <span>⚠️</span>
                <span>Perhatian saat proses import:</span>
            </div>
            <div>{{ session('warning') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Laporan Kegagalan Baris (Failures Report) --}}
    @if (session('import_failures'))
        <div class="mb-8 bg-rose-50/70 border border-rose-200 rounded-2xl p-6">
            <h3 class="text-base font-bold text-rose-900 mb-2 flex items-center space-x-2">
                <span>❌</span>
                <span>Daftar Baris yang Dilewati / Tidak Valid:</span>
            </h3>
            <p class="text-xs text-rose-700 mb-4">
                Baris-baris berikut gagal diimpor karena tidak memenuhi aturan validasi. Silakan perbaiki data pada baris tersebut dan unggah kembali.
            </p>

            <div class="overflow-x-auto bg-white rounded-xl border border-rose-200 shadow-sm">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-rose-100/50 text-rose-900 uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-3">Baris ke</th>
                            <th class="px-4 py-3">Kolom</th>
                            <th class="px-4 py-3">Keterangan Error</th>
                            <th class="px-4 py-3">Data Terinput</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-100">
                        @foreach (session('import_failures') as $failure)
                            <tr class="hover:bg-rose-50/40">
                                <td class="px-4 py-2.5 font-bold text-rose-800">
                                    Baris {{ $failure['row'] }}
                                </td>
                                <td class="px-4 py-2.5 font-mono text-slate-600">
                                    {{ $failure['attribute'] }}
                                </td>
                                <td class="px-4 py-2.5 text-rose-700 font-medium">
                                    {{ implode(', ', $failure['errors']) }}
                                </td>
                                <td class="px-4 py-2.5 text-slate-500 font-mono text-[11px] truncate max-w-xs">
                                    {{ json_encode($failure['values'], JSON_UNESCAPED_UNICODE) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- SECTION 1: Unduh Format Template --}}
    <div class="mb-8">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Langkah 1: Unduh Format Template Excel</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Template Siswa Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-indigo-300 transition-colors">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Template Akun Siswa</h3>
                            <p class="text-xs text-slate-500">Format khusus data siswa</p>
                        </div>
                    </div>
                    <ul class="text-xs text-slate-600 space-y-1.5 mt-3 mb-4 list-disc list-inside">
                        <li>Kolom: <strong>NIS, Nama Lengkap, Email, Jenis Kelamin (L/P), No HP</strong></li>
                        <li>Password otomatis menggunakan <strong>NIS siswa</strong>.</li>
                        <li>Kelas (X/XI) dan pendaftaran ekskul diatur lewat pilihan pada Langkah 2.</li>
                    </ul>
                </div>
                <a href="{{ route('admin.users.template', ['type' => 'student']) }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh Template Siswa (.xlsx)
                </a>
            </div>

            {{-- Template Instruktur Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-emerald-300 transition-colors">
                <div>
                    <div class="flex items-center space-x-3 mb-2">,
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Template Akun Instruktur</h3>
                            <p class="text-xs text-slate-500">Format data pembina ekskul</p>
                        </div>
                    </div>
                    <ul class="text-xs text-slate-600 space-y-1.5 mt-3 mb-4 list-disc list-inside">
                        <li>Kolom: <strong>Nama Lengkap, Email</strong></li>
                        <li>Password default otomatis: <strong>password123</strong>.</li>
                        <li>Instruktur dapat mengganti password setelah login.</li>
                    </ul>
                </div>
                <a href="{{ route('admin.users.template', ['type' => 'instructor']) }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh Template Instruktur (.xlsx)
                </a>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Form Upload File --}}
    <div>
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Langkah 2: Unggah File Spreadsheet</h2>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Pilih Tipe Akun --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Jenis Akun yang Diimpor <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center p-3.5 border rounded-xl cursor-pointer hover:border-indigo-400 transition-colors {{ old('type', 'student') === 'student' ? 'border-indigo-600 bg-indigo-50/40 ring-2 ring-indigo-500/20' : 'border-slate-300' }}" id="type-card-student">
                            <input type="radio" name="type" value="student" class="sr-only" {{ old('type', 'student') === 'student' ? 'checked' : '' }} onchange="selectType('student')">
                            <div>
                                <div class="font-bold text-xs text-slate-900">Data Siswa</div>
                                <div class="text-[11px] text-slate-500">Import akun & data diri siswa</div>
                            </div>
                        </label>

                        <label class="flex items-center p-3.5 border rounded-xl cursor-pointer hover:border-indigo-400 transition-colors {{ old('type') === 'instructor' ? 'border-indigo-600 bg-indigo-50/40 ring-2 ring-indigo-500/20' : 'border-slate-300' }}" id="type-card-instructor">
                            <input type="radio" name="type" value="instructor" class="sr-only" {{ old('type') === 'instructor' ? 'checked' : '' }} onchange="selectType('instructor')">
                            <div>
                                <div class="font-bold text-xs text-slate-900">Data Instruktur</div>
                                <div class="text-[11px] text-slate-500">Import akun pembina ekskul</div>
                            </div>
                        </label>
                    </div>
                    @error('type')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Kelas (khusus siswa, wajib) --}}
                <div id="grade-level-wrapper" class="{{ old('type', 'student') === 'student' ? '' : 'hidden' }}">
                    <label for="grade_level" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Kelas <span class="text-rose-500">*</span>
                    </label>
                    <select id="grade_level" name="grade_level" required @if (old('type', 'student') !== 'student') disabled @endif
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-shadow @error('grade_level') border-rose-500 ring-rose-200 @enderror">
                        <option value="">— Pilih Kelas —</option>
                        <option value="X" @selected(old('grade_level') === 'X')>X</option>
                        <option value="XI" @selected(old('grade_level') === 'XI')>XI</option>
                    </select>
                    <p class="mt-1.5 text-xs text-slate-500">
                        Kelas ini berlaku untuk seluruh siswa pada file yang diimpor.
                    </p>
                    @error('grade_level')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Ekstrakurikuler (khusus siswa) --}}
                <div id="extracurricular-wrapper" class="{{ old('type', 'student') === 'student' ? '' : 'hidden' }}">
                    <label for="extracurricular_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Daftarkan ke Ekstrakurikuler
                        <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <select id="extracurricular_id" name="extracurricular_id" @if (old('type', 'student') !== 'student') disabled @endif
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-shadow @error('extracurricular_id') border-rose-500 ring-rose-200 @enderror">
                        <option value="">— Tidak mendaftarkan ekskul —</option>
                        @foreach ($extracurriculars as $extracurricular)
                            <option value="{{ $extracurricular->id }}" @selected((string) old('extracurricular_id') === (string) $extracurricular->id)>
                                {{ $extracurricular->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-slate-500">
                        Jika dipilih, seluruh siswa pada file ini langsung berstatus <strong>Diterima (accepted)</strong> di ekstrakurikuler tersebut. Biarkan kosong untuk status <strong>pending</strong> seperti biasa.
                    </p>
                    @error('extracurricular_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- File Upload Drop Zone --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">File Excel (.xlsx, .xls, atau .csv) <span class="text-rose-500">*</span></label>
                    <label for="excel-file"
                        class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-slate-300 rounded-2xl cursor-pointer bg-slate-50 hover:bg-indigo-50 hover:border-indigo-400 transition-colors group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 text-slate-400 group-hover:text-indigo-600 mb-3 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mb-1 text-sm text-slate-600 font-semibold group-hover:text-indigo-700">
                                <span id="file-label-text">Klik untuk memilih file</span>
                            </p>
                            <p class="text-xs text-slate-400">Format .xlsx, .xls, atau .csv (Maks. 5 MB)</p>
                        </div>
                        <input id="excel-file" name="file" type="file" accept=".xlsx,.xls,.csv" required class="hidden">
                    </label>
                    @error('file')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Action --}}
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.users.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Mulai Import Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const fileInput = document.getElementById('excel-file');
    const labelText = document.getElementById('file-label-text');

    fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            labelText.textContent = '📄 ' + this.files[0].name + ' (' + (this.files[0].size / 1024).toFixed(1) + ' KB)';
        }
    });

    function selectType(type) {
        const studentCard = document.getElementById('type-card-student');
        const instructorCard = document.getElementById('type-card-instructor');
        const gradeLevelWrapper = document.getElementById('grade-level-wrapper');
        const gradeLevelSelect = document.getElementById('grade_level');
        const extracurricularWrapper = document.getElementById('extracurricular-wrapper');
        const extracurricularSelect = document.getElementById('extracurricular_id');

        if (type === 'student') {
            studentCard.classList.add('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            studentCard.classList.remove('border-slate-300');
            instructorCard.classList.remove('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            instructorCard.classList.add('border-slate-300');

            // Kelas dan ekskul hanya relevan untuk akun siswa.
            gradeLevelWrapper.classList.remove('hidden');
            gradeLevelSelect.disabled = false;
            extracurricularWrapper.classList.remove('hidden');
            extracurricularSelect.disabled = false;
        } else {
            instructorCard.classList.add('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            instructorCard.classList.remove('border-slate-300');
            studentCard.classList.remove('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            studentCard.classList.add('border-slate-300');

            gradeLevelWrapper.classList.add('hidden');
            gradeLevelSelect.disabled = true;
            extracurricularWrapper.classList.add('hidden');
            extracurricularSelect.disabled = true;
        }
    }

    // Sinkronkan tampilan dropdown ekskul dengan tipe akun yang sedang dipilih.
    selectType(document.querySelector('input[name="type"]:checked')?.value || 'student');
</script>
@endsection
