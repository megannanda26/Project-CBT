@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $hasProfileErrors = $errors->profileUpdate->any();
    $hasPasswordErrors = $errors->passwordUpdate->any();
@endphp

<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Dashboard Siswa</h1>
        <p class="text-sm text-slate-600 mt-1">Selamat datang, {{ $user->name }}. Lihat status pendaftaran dan kegiatan ekskul Anda.</p>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif
    @error('exit_reason')
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            {{ $message }}
        </div>
    @enderror

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Kartu Profil Siswa --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-4 border-b border-slate-100 pb-3">
                <h2 class="text-lg font-bold text-slate-800">Data Diri</h2>
                <button type="button" id="open-edit-profile-btn"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/70 transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit Data Diri</span>
                </button>
            </div>

            {{-- Foto Profil --}}
            <div class="flex items-center gap-4 mb-5 pb-4 border-b border-slate-100">
                <div class="w-16 h-16 rounded-2xl bg-blue-900 text-amber-400 flex items-center justify-center font-bold text-xl shadow-sm overflow-hidden border border-slate-200 shrink-0">
                    @if ($user->profile_photo)
                        <img src="{{ Storage::url($user->profile_photo) }}" alt="Foto Profil {{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Foto Profil</p>
                    <p class="font-bold text-slate-900 truncate">{{ $student?->full_name ?? $user->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                </div>
            </div>

            @if ($student)
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-500 text-xs">NIS</dt>
                        <dd class="font-semibold text-slate-800">{{ $student->nis }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Nama Lengkap</dt>
                        <dd class="font-semibold text-slate-800">{{ $student->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Kelas</dt>
                        <dd class="font-semibold text-slate-800">{{ $student->grade_class }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Jenis Kelamin</dt>
                        <dd class="font-semibold text-slate-800">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">No. Telepon / WA</dt>
                        <dd class="font-semibold text-slate-800">{{ $student->phone_number ?? '-' }}</dd>
                    </div>
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <dt class="text-slate-500 text-xs">Password</dt>
                            <dd class="font-semibold text-slate-800 tracking-widest">••••••••</dd>
                        </div>
                        <button type="button" id="open-change-password-btn"
                            class="px-3 py-1.5 text-xs font-semibold rounded-xl text-blue-900 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors cursor-pointer whitespace-nowrap">
                            Ganti Password
                        </button>
                    </div>
                </dl>
            @else
                <div class="space-y-3 text-sm">
                    <p class="text-sm text-amber-600">Profil data siswa Anda belum lengkap. Klik "Edit Data Diri" untuk melengkapi kelas dan nomor telepon.</p>
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-slate-500 text-xs">Password</span>
                            <span class="font-semibold text-slate-800 tracking-widest">••••••••</span>
                        </div>
                        <button type="button" id="open-change-password-btn"
                            class="px-3 py-1.5 text-xs font-semibold rounded-xl text-blue-900 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors cursor-pointer whitespace-nowrap">
                            Ganti Password
                        </button>
                    </div>
                </div>
            @endif
        </div>

        {{-- Kartu Status Ekskul --}}
        <div class="md:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">Ekstrakurikuler Wajib & Diikuti</h2>
                        @if ($student)
                            @php
                                $fulfilledCount = collect($checklist)->where('fulfilled', true)->count();
                                $targetCount = $student->expectedMandatoryCount();
                                $gradeLevel = $student->gradeLevel();
                            @endphp
                            <p class="text-xs text-slate-500 mt-0.5">
                                Kelengkapan wajib: <strong class="text-slate-800">{{ $fulfilledCount }} / {{ $targetCount }} ekskul</strong>
                                ({{ $student->gender === 'P' ? 'Siswi Perempuan: 4 Ekskul' : 'Siswa Laki-laki: 3 Ekskul' }})
                            </p>
                        @endif
                    </div>
                    <a href="{{ route('student.extracurriculars.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 whitespace-nowrap">
                        Lihat Katalog Ekskul &rarr;
                    </a>
                </div>

                @if ($student)
                    @if ($student->gradeLevel() === null)
                        <div class="mb-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                            <strong>Kelas belum ditentukan ({{ $student->grade_class }}):</strong> Klik <strong>Edit Data Diri</strong> untuk mengisi kelas Anda (contoh: <code>X RPL 1</code> atau <code>XI RPL 1</code>) agar kewajiban Pramuka (Kelas X) atau Produktif (Kelas XI) tampil sesuai tingkat kelas Anda.
                        </div>
                    @endif

                    <div class="space-y-3">
                        @foreach ($checklist as $slot)
                            @php
                                $enrollment = $slot['enrollment'];
                                $ekskul = $enrollment?->extracurricular;
                                $status = $enrollment?->registration_status;
                                $cardStyle = match ($status) {
                                    'accepted' => 'bg-emerald-50/50 border-emerald-200',
                                    'pending' => 'bg-amber-50/50 border-amber-200',
                                    'exit_request' => 'bg-orange-50/50 border-orange-200',
                                    'rejected' => 'bg-rose-50/50 border-rose-200',
                                    default => 'bg-slate-50/70 border-slate-200',
                                };
                            @endphp
                            <div class="p-4 rounded-2xl border {{ $cardStyle }}">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-bold uppercase tracking-wide text-blue-900">{{ $slot['label'] }}</span>
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-white text-slate-600 border border-slate-200">
                                                {{ $slot['category'] }}
                                            </span>
                                        </div>

                                        @if ($ekskul)
                                            <h3 class="font-bold text-slate-900 text-base mt-1">{{ $ekskul->name }}</h3>
                                            <p class="text-xs text-slate-600">Jadwal: {{ $ekskul->schedule }}</p>
                                            @if ($status === 'exit_request' && filled($enrollment?->exit_reason))
                                                <p class="text-xs text-orange-800 mt-1.5 bg-white/80 px-2.5 py-1.5 rounded-lg border border-orange-200/80">
                                                    <strong>Alasan keluar:</strong> {{ $enrollment->exit_reason }}
                                                </p>
                                            @elseif ($status === 'pending' && filled($enrollment?->registration_reason))
                                                <p class="text-xs text-amber-900 mt-1.5 bg-white/80 px-2.5 py-1.5 rounded-lg border border-amber-200/80">
                                                    <strong>Alasan daftar:</strong> {{ $enrollment->registration_reason }}
                                                </p>
                                            @endif
                                        @else
                                            <p class="text-xs text-slate-500 mt-1">{{ $slot['description'] }}</p>
                                        @endif
                                    </div>

                                    <div class="shrink-0">
                                        @if ($status === 'accepted')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">
                                                Siswa Aktif
                                            </span>
                                        @elseif ($status === 'pending')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800">
                                                 Menunggu Persetujuan
                                            </span>
                                        @elseif ($status === 'exit_request')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-800">
                                                Mengajukan Keluar
                                            </span>
                                        @elseif ($status === 'rejected')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-800">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-200 text-slate-700">
                                                Belum Terdaftar
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2">
                                    @if ($status === 'accepted' && $ekskul)
                                        <a href="{{ route('student.attendances.index', ['extracurricular_id' => $ekskul->id]) }}"
                                            class="inline-flex text-xs font-bold text-indigo-700 hover:text-indigo-900 bg-white px-3 py-1.5 rounded-lg border border-indigo-200 shadow-2xs transition-colors">
                                            Rekap Presensi &rarr;
                                        </a>

                                        @if (! $slot['is_mandatory_pramuka'])
                                            <button type="button"
                                                data-open-leave-modal
                                                data-leave-url="{{ route('student.extracurriculars.leave', $ekskul->id) }}"
                                                data-ekskul-name="{{ $ekskul->name }}"
                                                class="inline-flex text-xs font-bold text-rose-700 hover:text-rose-900 bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-200 transition-colors cursor-pointer">
                                                 Mengajukan Keluar
                                            </button>
                                        @else
                                            <span class="text-[11px] font-medium text-emerald-700">Wajib diikuti siswa kelas X</span>
                                        @endif
                                    @elseif ($status === 'pending' && $ekskul)
                                        <span class="text-xs text-amber-800">Menunggu verifikasi pembina/admin.</span>
                                        <form action="{{ route('student.extracurriculars.cancel', $ekskul->id) }}" method="POST"
                                            data-confirm="Apakah Anda yakin ingin membatalkan pengajuan pendaftaran ke ekstrakurikuler {{ $ekskul->name }}?"
                                            data-confirm-title="Batalkan Pendaftaran?"
                                            data-confirm-button="Ya, Batalkan"
                                            data-confirm-variant="danger"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex text-xs font-semibold text-rose-700 hover:text-rose-900 bg-white px-3 py-1.5 rounded-lg border border-rose-200 transition-colors cursor-pointer">
                                                Batalkan Pendaftaran
                                            </button>
                                        </form>
                                    @elseif ($status === 'exit_request')
                                        <span class="text-xs text-orange-700">Pengajuan keluar sedang diproses oleh pembina/admin.</span>
                                    @else
                                        <span class="text-xs text-slate-500">
                                            {{ $status === 'rejected' ? 'Pengajuan sebelumnya ditolak. Silakan pilih kembali.' : 'Segera pilih ekstrakurikuler untuk melengkapi slot ini.' }}
                                        </span>
                                        <a href="{{ route('student.extracurriculars.index', ['category' => $slot['category']]) }}"
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-blue-900 hover:bg-blue-800 text-white transition-colors">
                                            Pilih {{ $slot['category'] }} &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center text-slate-500">
                        <p class="text-sm font-medium text-slate-700">Profil data siswa Anda belum tersedia.</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Klik "Edit Data Diri" untuk melengkapi kelas dan nomor telepon Anda terlebih dahulu.</p>
                    </div>
                @endif
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 text-xs text-slate-400 flex justify-between">
                <span>SIM Ekstrakurikuler Siswa</span>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Data Diri (Hanya Foto Profil, Kelas, No. Telepon, dan Password Opsional) --}}
<div id="edit-profile-modal" role="dialog" aria-modal="true" aria-labelledby="edit-profile-modal-title"
    class="fixed inset-0 z-50 {{ $hasProfileErrors ? 'flex' : 'hidden' }} items-center justify-center p-4">
    <div data-modal-close="edit-profile-modal" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-7">
        <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-slate-100">
            <div>
                <h2 id="edit-profile-modal-title" class="text-lg font-bold text-slate-900">Edit Data Diri</h2>
                <p class="text-xs text-slate-500 mt-0.5">Anda hanya dapat mengubah foto profil, kelas, nomor telepon, dan password.</p>
            </div>
            <button type="button" data-modal-close="edit-profile-modal"
                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Tutup modal edit data diri">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')

            {{-- Foto Profil --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Profil</label>
                <div class="flex items-center gap-4">
                    <div id="profile-photo-preview-box"
                        class="w-16 h-16 rounded-2xl bg-blue-900 text-amber-400 flex items-center justify-center font-bold text-xl overflow-hidden border border-slate-200 shrink-0">
                        @if ($user->profile_photo)
                            <img id="profile-photo-preview-img" src="{{ Storage::url($user->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                        @else
                            <span id="profile-photo-fallback">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <img id="profile-photo-preview-img" src="#" alt="Preview Foto Profil" class="hidden w-full h-full object-cover">
                        @endif
                    </div>

                    <div class="flex-1 space-y-2">
                        <input type="file" name="profile_photo" id="profile_photo" accept="image/jpg,image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400">JPG, JPEG, PNG, atau WEBP · Maks. 2 MB</p>

                        @if ($user->profile_photo)
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remove_profile_photo" id="remove_profile_photo" value="1"
                                    class="w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                <span class="text-xs font-medium text-rose-600">Hapus foto profil saat ini</span>
                            </label>
                        @endif
                    </div>
                </div>
                @error('profile_photo', 'profileUpdate')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kelas --}}
            <div>
                <label for="grade_class" class="block text-sm font-semibold text-slate-700">
                    Kelas <span class="text-rose-500">*</span>
                </label>
                <div class="mt-1.5">
                    <input type="text" name="grade_class" id="grade_class"
                        value="{{ old('grade_class', $student?->grade_class ?? '') }}"
                        required placeholder="Contoh: XI RPL 1"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('grade_class', 'profileUpdate') border-rose-500 @enderror">
                </div>
                @error('grade_class', 'profileUpdate')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- No. Telepon / WA --}}
            <div>
                <label for="phone_number" class="block text-sm font-semibold text-slate-700">No. Telepon / WA</label>
                <div class="mt-1.5">
                    <input type="text" name="phone_number" id="phone_number"
                        value="{{ old('phone_number', $student?->phone_number ?? '') }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('phone_number', 'profileUpdate') border-rose-500 @enderror">
                </div>
                @error('phone_number', 'profileUpdate')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" data-modal-close="edit-profile-modal"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ganti Password Khusus --}}
<div id="change-password-modal" role="dialog" aria-modal="true" aria-labelledby="change-password-modal-title"
    class="fixed inset-0 z-50 {{ $hasPasswordErrors ? 'flex' : 'hidden' }} items-center justify-center p-4">
    <div data-modal-close="change-password-modal" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-7">
        <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-slate-100">
            <div>
                <h2 id="change-password-modal-title" class="text-lg font-bold text-slate-900">Ganti Password</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui password akun Anda secara berkala untuk keamanan.</p>
            </div>
            <button type="button" data-modal-close="change-password-modal"
                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Tutup modal ganti password">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('student.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="pw_current_password" class="block text-sm font-semibold text-slate-700">
                    Password Saat Ini <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <input type="password" name="current_password" id="pw_current_password" required autocomplete="current-password"
                        placeholder="Masukkan password saat ini"
                        class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 @error('current_password', 'passwordUpdate') border-rose-500 @enderror">
                    <button type="button" data-toggle-password="pw_current_password"
                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 cursor-pointer"
                        aria-label="Tampilkan/sembunyikan password">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                @error('current_password', 'passwordUpdate')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pw_new_password" class="block text-sm font-semibold text-slate-700">
                    Password Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <input type="password" name="password" id="pw_new_password" required autocomplete="new-password"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 @error('password', 'passwordUpdate') border-rose-500 @enderror">
                    <button type="button" data-toggle-password="pw_new_password"
                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 cursor-pointer"
                        aria-label="Tampilkan/sembunyikan password">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                @error('password', 'passwordUpdate')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pw_new_password_confirmation" class="block text-sm font-semibold text-slate-700">
                    Konfirmasi Password Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative mt-1.5">
                    <input type="password" name="password_confirmation" id="pw_new_password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900">
                    <button type="button" data-toggle-password="pw_new_password_confirmation"
                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 cursor-pointer"
                        aria-label="Tampilkan/sembunyikan password">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" data-modal-close="change-password-modal"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Alert Konfirmasi & Alasan Mengajukan Keluar Ekskul --}}
<div id="leave-ekskul-modal" role="dialog" aria-modal="true" aria-labelledby="leave-ekskul-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div data-modal-close="leave-ekskul-modal" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl p-6">
        <div class="flex items-start justify-between gap-4 pb-3 mb-4 border-b border-slate-100">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 mb-1.5">
                    Pengajuan Keluar
                </span>
                <h2 id="leave-ekskul-modal-title" class="text-lg font-bold text-slate-900">
                    Keluar dari <span id="leave-modal-ekskul-name" class="text-rose-700"></span>?
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tuliskan alasan Anda mengajukan keluar untuk ditinjau oleh pembina/admin.
                </p>
            </div>
            <button type="button" data-modal-close="leave-ekskul-modal"
                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                aria-label="Tutup modal pengajuan keluar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="leave-ekskul-form" method="POST" action="#" class="space-y-4">
            @csrf
            <div>
                <label for="exit_reason" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Alasan Mengajukan Keluar <span class="text-rose-500">*</span>
                </label>
                <textarea name="exit_reason" id="exit_reason" rows="3" required maxlength="500"
                    placeholder="Contoh: Jadwal berbenturan dengan kegiatan bimbingan lomba sekolah / ingin berpindah minat ekskul..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500"></textarea>
                <p class="mt-1 text-[11px] text-slate-400">Maksimal 500 karakter · Status keanggotaan tetap aktif hingga pengajuan disetujui.</p>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" data-modal-close="leave-ekskul-modal"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    Kirim Pengajuan Keluar
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const openModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        const editProfileBtn = document.getElementById('open-edit-profile-btn');
        if (editProfileBtn) {
            editProfileBtn.addEventListener('click', () => openModal('edit-profile-modal'));
        }

        const changePasswordBtn = document.getElementById('open-change-password-btn');
        if (changePasswordBtn) {
            changePasswordBtn.addEventListener('click', () => openModal('change-password-modal'));
        }

        const leaveForm = document.getElementById('leave-ekskul-form');
        const leaveEkskulNameEl = document.getElementById('leave-modal-ekskul-name');
        const exitReasonInput = document.getElementById('exit_reason');

        document.querySelectorAll('[data-open-leave-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!leaveForm) return;
                leaveForm.action = btn.getAttribute('data-leave-url');
                if (leaveEkskulNameEl) leaveEkskulNameEl.textContent = btn.getAttribute('data-ekskul-name') || '';
                if (exitReasonInput) exitReasonInput.value = '';
                openModal('leave-ekskul-modal');
                setTimeout(() => exitReasonInput?.focus(), 50);
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach((el) => {
            el.addEventListener('click', () => closeModal(el.getAttribute('data-modal-close')));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModal('edit-profile-modal');
                closeModal('change-password-modal');
                closeModal('leave-ekskul-modal');
            }
        });

        // Preview foto profil sebelum diunggah
        const photoInput = document.getElementById('profile_photo');
        const previewImg = document.getElementById('profile-photo-preview-img');
        const fallbackText = document.getElementById('profile-photo-fallback');
        const removePhotoCheckbox = document.getElementById('remove_profile_photo');

        if (photoInput && previewImg) {
            photoInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('hidden');
                        if (fallbackText) fallbackText.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                    if (removePhotoCheckbox) removePhotoCheckbox.checked = false;
                }
            });
        }

        // Toggle visibility input password
        document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);
                if (!input) return;
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        });
    });
</script>
@endpush
@endsection
