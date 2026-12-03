@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section & Filter Kategori --}}
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Katalog Pilihan Ekstrakurikuler</h1>
            <p class="text-sm text-slate-600 mt-1">Jelajahi dan lengkapi kewajiban ekstrakurikuler sesuai tingkat kelas dan kategori.</p>
        </div>

        <form method="GET" action="{{ route('student.extracurriculars.index') }}" class="flex flex-wrap items-center gap-2.5 self-start lg:self-auto">
            <label for="category" class="text-xs sm:text-sm font-semibold text-slate-700 whitespace-nowrap">
                Kategori:
            </label>
            <select name="category" id="category" onchange="this.form.submit()"
                class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-700 shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption }}" @selected($selectedCategory === $categoryOption)>
                        {{ $categoryOption }}
                    </option>
                @endforeach
            </select>

            @if ($subCategories->isNotEmpty())
                <select name="sub_category" id="sub_category" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-700 shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 cursor-pointer">
                    <option value="">Semua Sub-Kategori</option>
                    @foreach ($subCategories as $subCategoryOption)
                        <option value="{{ $subCategoryOption }}" @selected($selectedSubCategory === $subCategoryOption)>
                            {{ $subCategoryOption }}
                        </option>
                    @endforeach
                </select>
            @endif

            @if ($selectedCategory || $selectedSubCategory)
                <a href="{{ route('student.extracurriculars.index') }}"
                    class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors whitespace-nowrap">
                    Reset
                </a>
            @endif
        </form>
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

    {{-- Ringkasan Kelengkapan Ekskul Wajib Siswa --}}
    @if ($student)
        @php
            $fulfilledCount = collect($checklist)->where('fulfilled', true)->count();
            $targetCount = $student->expectedMandatoryCount();
        @endphp
        <div class="mb-8 p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Status Kewajiban Ekstrakurikuler Anda</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kelas: <strong>{{ $student->grade_class }}</strong> ·
                        {{ $student->gender === 'P' ? 'Siswi Perempuan (Target: 4 Ekskul)' : 'Siswa Laki-laki (Target: 3 Ekskul)' }}
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $fulfilledCount >= $targetCount ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-50 text-blue-900 border border-blue-200' }}">
                    {{ $fulfilledCount }} / {{ $targetCount }} Terpenuhi
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($checklist as $slot)
                    @php
                        $slotEnrollment = $slot['enrollment'];
                        $slotEkskul = $slotEnrollment?->extracurricular;
                        $slotStatus = $slotEnrollment?->registration_status;
                    @endphp
                    <div class="p-3 rounded-xl border {{ $slotStatus === 'accepted' ? 'bg-emerald-50/70 border-emerald-200' : ($slotStatus === 'pending' ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200') }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold text-slate-700">{{ $slot['label'] }}</span>
                            @if ($slotStatus === 'accepted')
                                <span class="text-[10px] font-bold text-emerald-700">✓ Aktif</span>
                            @elseif ($slotStatus === 'pending')
                                <span class="text-[10px] font-bold text-amber-700">⏳ Pending</span>
                            @elseif ($slotStatus === 'exit_request')
                                <span class="text-[10px] font-bold text-orange-700">🚪 Keluar</span>
                            @else
                                <span class="text-[10px] font-semibold text-slate-400">Belum</span>
                            @endif
                        </div>
                        <div class="mt-1 text-xs font-semibold text-slate-900 truncate">
                            {{ $slotEkskul?->name ?? 'Belum dipilih' }}
                        </div>

                        @if ($slotStatus === 'pending' && $slotEkskul)
                            <form action="{{ route('student.extracurriculars.cancel', $slotEkskul->id) }}" method="POST" class="mt-2"
                                onsubmit="return confirm('Batalkan pengajuan pendaftaran ke {{ $slotEkskul->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-semibold text-rose-600 hover:underline cursor-pointer">
                                    Batalkan Pengajuan
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Grid of Extracurricular Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($extracurriculars as $ekskul)
            @php
                $enrollment = $enrollmentsByEkskul->get($ekskul->id);
                $status = $enrollment?->registration_status;
                $canApply = $eligibility[$ekskul->id]['allowed'] ?? true;
                $blockedReason = $eligibility[$ekskul->id]['reason'] ?? null;
            @endphp
            <div class="relative bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow overflow-hidden">
                {{-- Background Image dengan fade gradasi halus di bagian atas --}}
                @if ($ekskul->image)
                    <div class="absolute inset-x-0 top-0 h-48 pointer-events-none overflow-hidden z-0">
                        <img src="{{ Storage::url($ekskul->image) }}" alt="{{ $ekskul->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/70 to-white"></div>
                    </div>
                @endif

                {{-- Konten Utama Card --}}
                <div class="relative z-10 flex flex-col justify-between h-full">
                    <div>
                        {{-- Header Card --}}
                        <div class="flex items-start justify-end gap-2">
                            <div class="flex flex-wrap justify-end gap-1.5">
                                @if ($ekskul->category)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50/95 text-blue-900 border border-blue-200 shadow-2xs backdrop-blur-xs">
                                        {{ $ekskul->category }}
                                    </span>
                                @endif
                                @if ($ekskul->sub_category)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100/95 text-slate-700 border border-slate-200 backdrop-blur-xs">
                                        {{ $ekskul->sub_category }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h3 class="text-2xl font-bold text-slate-900 mt-4">{{ $ekskul->name }}</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5 line-clamp-3 leading-relaxed">
                            {{ $ekskul->description ?? 'Kegiatan ekstrakurikuler sekolah.' }}
                        </p>

                        {{-- Info Jadwal & Pembina --}}
                        <div class="mt-5 space-y-2 text-xs sm:text-sm text-slate-600 pt-4 border-t border-slate-100">
                            <div class="flex items-center space-x-2">
                                <span class="text-slate-400">🗓️</span>
                                <span><strong>Jadwal:</strong> {{ $ekskul->schedule }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-slate-400">👤</span>
                                <span><strong>Pembina:</strong> {{ $ekskul->instructor->name ?? 'Belum ditentukan' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Button (hanya untuk siswa login) --}}
                    @if (auth()->check() && auth()->user()->isStudent())
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            @if ($status === 'accepted')
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-emerald-100 text-emerald-800 cursor-default">
                                    ✓ Anda Sudah Terdaftar
                                </button>
                            @elseif ($status === 'pending')
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-amber-100 text-amber-800 cursor-default">
                                    ⏳ Menunggu Persetujuan
                                </button>
                            @elseif ($status === 'exit_request')
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-orange-100 text-orange-800 cursor-default">
                                    🚪 Pengajuan Keluar Diproses
                                </button>
                            @elseif (! $canApply)
                                <button disabled title="{{ $blockedReason }}"
                                    class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-slate-100 text-slate-500 cursor-not-allowed">
                                    {{ $blockedReason }}
                                </button>
                            @else
                                <form action="{{ route('student.extracurriculars.apply', $ekskul->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin mendaftar ke ekstrakurikuler {{ $ekskul->name }}?');">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 px-4 text-xs sm:text-sm font-semibold rounded-xl bg-[#1e3a8a] hover:bg-blue-900 text-white shadow-sm transition-colors flex items-center justify-center space-x-1 cursor-pointer">
                                        <span>Daftar Ekstrakurikuler Ini</span>
                                        <span>&rarr;</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 text-slate-500">
                @if ($selectedCategory || $selectedSubCategory)
                    <p class="text-sm font-medium text-slate-700">
                        Belum ada ekstrakurikuler pada filter kategori yang dipilih.
                    </p>
                    <a href="{{ route('student.extracurriculars.index') }}"
                        class="inline-flex items-center mt-3 px-4 py-2 text-xs font-semibold rounded-xl bg-blue-900 text-white hover:bg-blue-800 transition-colors">
                        Tampilkan Semua Kategori
                    </a>
                @else
                    <p class="text-sm text-slate-400">Belum ada kegiatan ekstrakurikuler yang dibuka.</p>
                @endif
            </div>
        @endforelse
    </div>
</div>
@endsection
