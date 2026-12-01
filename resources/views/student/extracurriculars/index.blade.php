@extends('layouts.app')

@section('content')
<div class="  min-h-[90vh]  max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section & Filter Kategori --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Pilihan Ekstrakurikuler</h1>
            <p class="text-sm text-slate-600 mt-1">Jelajahi dan daftarkan dirimu ke kegiatan ekstrakurikuler sekolah yang diminati.</p>
        </div>

        <form method="GET" action="{{ route('student.extracurriculars.index') }}" class="flex items-center gap-2.5 self-start sm:self-auto">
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
            @if ($selectedCategory)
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

    {{-- Current Registration Status Banner --}}
    @if ($student && $student->extracurricular)
        @if ($student->registration_status === 'pending')
            <div class="mb-8 p-5 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 mb-1">
                        Pendaftaran Menunggu Persetujuan
                    </span>
                    <h3 class="font-bold text-amber-900">
                        Kamu telah mengajukan pendaftaran ke: {{ $student->extracurricular->name }}
                    </h3>
                    <p class="text-xs text-amber-700 mt-0.5">
                        Pengajuanmu sedang ditinjau oleh Pembina atau Administrator sekolah.
                    </p>
                </div>
                <form action="{{ route('student.extracurriculars.cancel') }}" method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pendaftaran ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl text-rose-600 bg-white border border-rose-200 hover:bg-rose-50 transition-colors">
                        Batalkan Pendaftaran
                    </button>
                </form>
            </div>
        @elseif ($student->registration_status === 'accepted')
            <div class="mb-8 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-1">
                        Aktif Terdaftar
                    </span>
                    <h3 class="font-bold text-emerald-900">
                        Kamu adalah anggota resmi ekstrakurikuler: {{ $student->extracurricular->name }}
                    </h3>
                    <p class="text-xs text-emerald-700 mt-0.5">
                        Jadwal kegiatan: {{ $student->extracurricular->schedule }}
                    </p>
                </div>
            </div>
        @endif
    @endif

    {{-- Grid of Extracurricular Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($extracurriculars as $ekskul)
            @php
                $isCurrent = $student && $student->extracurricular_id === $ekskul->id;
                $isPending = $isCurrent && $student->registration_status === 'pending';
                $isAccepted = $isCurrent && $student->registration_status === 'accepted';
                $hasOtherAccepted = $student && $student->registration_status === 'accepted' && !$isCurrent;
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
                        <div class="flex items-start justify-between gap-2">
                            <div class="w-14 h-14 rounded-2xl bg-white/95 backdrop-blur-sm shadow-sm border border-slate-100 flex items-center justify-center text-3xl">
                                @if(str_contains(strtolower($ekskul->name), 'basket')) 🏀
                                @elseif(str_contains(strtolower($ekskul->name), 'volly') || str_contains(strtolower($ekskul->name), 'voli')) 🏐
                                @elseif(str_contains(strtolower($ekskul->name), 'badminton')) 🏸
                                @elseif($ekskul->category === 'Seni & Budaya') 🎨
                                @elseif($ekskul->category === 'Keterampilan & Keputrian') 🧵
                                @elseif($ekskul->category === 'Teknologi') 💻
                                @elseif($ekskul->category === 'Produktif') 🛠️
                                @elseif($ekskul->category === 'Bahasa & Komunikasi') 🗣️
                                @elseif($ekskul->category === 'Kepemimpinan') 🎖️
                                @elseif($ekskul->category === 'Sosial & Lingkungan') 🌱
                                @else ⚽ @endif
                            </div>

                            @if ($ekskul->category)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50/95 text-blue-900 border border-blue-200 shadow-2xs backdrop-blur-xs">
                                    {{ $ekskul->category }}
                                </span>
                            @endif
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
                            @if ($isAccepted)
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-emerald-100 text-emerald-800 cursor-default">
                                    ✓ Anda Sudah Terdaftar
                                </button>
                            @elseif ($isPending)
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-amber-100 text-amber-800 cursor-default">
                                    ⏳ Menunggu Persetujuan
                                </button>
                            @elseif ($hasOtherAccepted)
                                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-slate-100 text-slate-400 cursor-not-allowed">
                                    Sudah Terdaftar di Ekskul Lain
                                </button>
                            @else
                                <form action="{{ route('student.extracurriculars.apply', $ekskul->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin mendaftar ke ekstrakurikuler {{ $ekskul->name }}?');">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 px-4 text-xs sm:text-sm font-semibold rounded-xl bg-[#1e3a8a] hover:bg-blue-900 text-white shadow-sm transition-colors flex items-center justify-center space-x-1">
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
                @if ($selectedCategory)
                    <p class="text-sm font-medium text-slate-700">
                        Belum ada ekstrakurikuler pada kategori <span class="font-bold text-blue-900">{{ $selectedCategory }}</span>.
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
