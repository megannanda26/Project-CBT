@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Akun
        </a>
        <h1 class="text-2xl font-bold text-slate-900">Tambah Akun Pengguna Baru</h1>
        <p class="text-sm text-slate-600 mt-1">Buat akun untuk Siswa atau Instruktur baru secara manual.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Pilihan Role --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Akun <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 border rounded-xl cursor-pointer hover:border-indigo-400 transition-colors {{ old('role', 'student') === 'student' ? 'border-indigo-600 bg-indigo-50/40 ring-2 ring-indigo-500/20' : 'border-slate-300 bg-white' }}" id="role-card-student">
                        <input type="radio" name="role" value="student" class="sr-only" {{ old('role', 'student') === 'student' ? 'checked' : '' }} onchange="toggleRole('student')">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">👨‍🎓</span>
                            <div>
                                <div class="font-bold text-sm text-slate-900">Akun Siswa</div>
                                <div class="text-xs text-slate-500">Akses dashboard siswa & pendaftaran ekskul</div>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border rounded-xl cursor-pointer hover:border-indigo-400 transition-colors {{ old('role') === 'instructor' ? 'border-indigo-600 bg-indigo-50/40 ring-2 ring-indigo-500/20' : 'border-slate-300 bg-white' }}" id="role-card-instructor">
                        <input type="radio" name="role" value="instructor" class="sr-only" {{ old('role') === 'instructor' ? 'checked' : '' }} onchange="toggleRole('instructor')">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">👨‍🏫</span>
                            <div>
                                <div class="font-bold text-sm text-slate-900">Akun Instruktur</div>
                                <div class="text-xs text-slate-500">Akses agenda kegiatan & presensi ekskul</div>
                            </div>
                        </div>
                    </label>
                </div>
                @error('role')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        placeholder="Contoh: Muhammad Rizki"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('name') border-rose-500 @enderror">
                </div>
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email <span class="text-rose-500">*</span></label>
                <div class="mt-1.5">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        placeholder="Contoh: rizki@smkwikrama.sch.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('email') border-rose-500 @enderror">
                </div>
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Section Khusus Siswa --}}
            <div id="student-fields" class="space-y-6 pt-4 border-t border-slate-100 {{ old('role', 'student') === 'instructor' ? 'hidden' : '' }}">
                <div class="flex items-center space-x-2 text-indigo-900 font-bold text-sm">
                    <span>📋</span>
                    <span>Informasi Data Diri Siswa</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    {{-- NIS --}}
                    <div>
                        <label for="nis" class="block text-sm font-semibold text-slate-700">Nomor Induk Siswa (NIS) <span class="text-rose-500">*</span></label>
                        <div class="mt-1.5">
                            <input type="text" name="nis" id="nis" value="{{ old('nis') }}"
                                placeholder="Contoh: 10245001"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('nis') border-rose-500 @enderror">
                        </div>
                        @error('nis')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label for="grade_class" class="block text-sm font-semibold text-slate-700">Kelas / Rombel <span class="text-rose-500">*</span></label>
                        <div class="mt-1.5">
                            <input type="text" name="grade_class" id="grade_class" value="{{ old('grade_class') }}"
                                placeholder="Contoh: XI PPLG 1"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('grade_class') border-rose-500 @enderror">
                        </div>
                        @error('grade_class')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    {{-- Jenis Kelamin --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin <span class="text-rose-500">*</span></label>
                        <div class="flex items-center space-x-6 mt-1">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="gender" value="L" class="text-indigo-600 focus:ring-indigo-500" {{ old('gender', 'L') === 'L' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-slate-700">Laki-laki (L)</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="gender" value="P" class="text-indigo-600 focus:ring-indigo-500" {{ old('gender') === 'P' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-slate-700">Perempuan (P)</span>
                            </label>
                        </div>
                        @error('gender')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No. HP / WhatsApp --}}
                    <div>
                        <label for="phone_number" class="block text-sm font-semibold text-slate-700">Nomor WhatsApp / HP</label>
                        <div class="mt-1.5">
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                        @error('phone_number')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Informasi Password Default --}}
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-800 space-y-1">
                <div class="font-bold flex items-center space-x-1.5">
                    <span>🔐</span>
                    <span>Ketentuan Password Awal:</span>
                </div>
                <div id="password-hint-student" class="{{ old('role', 'student') === 'instructor' ? 'hidden' : '' }}">
                    Password akun siswa otomatis diset ke <strong>NIS siswa</strong>. Siswa dapat login dengan NIS dan mengubah password secara mandiri setelah masuk.
                </div>
                <div id="password-hint-instructor" class="{{ old('role', 'student') === 'instructor' ? '' : 'hidden' }}">
                    Password akun instruktur otomatis diset ke default: <strong>password123</strong>. Disarankan instruktur segera mengubahnya setelah login.
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRole(role) {
        const studentFields = document.getElementById('student-fields');
        const studentCard = document.getElementById('role-card-student');
        const instructorCard = document.getElementById('role-card-instructor');
        const hintStudent = document.getElementById('password-hint-student');
        const hintInstructor = document.getElementById('password-hint-instructor');
        const nisInput = document.getElementById('nis');
        const gradeInput = document.getElementById('grade_class');

        if (role === 'student') {
            studentFields.classList.remove('hidden');
            hintStudent.classList.remove('hidden');
            hintInstructor.classList.add('hidden');
            nisInput.setAttribute('required', 'required');
            gradeInput.setAttribute('required', 'required');

            studentCard.classList.add('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            studentCard.classList.remove('border-slate-300', 'bg-white');
            instructorCard.classList.remove('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            instructorCard.classList.add('border-slate-300', 'bg-white');
        } else {
            studentFields.classList.add('hidden');
            hintStudent.classList.add('hidden');
            hintInstructor.classList.remove('hidden');
            nisInput.removeAttribute('required');
            gradeInput.removeAttribute('required');

            instructorCard.classList.add('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            instructorCard.classList.remove('border-slate-300', 'bg-white');
            studentCard.classList.remove('border-indigo-600', 'bg-indigo-50/40', 'ring-2', 'ring-indigo-500/20');
            studentCard.classList.add('border-slate-300', 'bg-white');
        }
    }
</script>
@endsection
