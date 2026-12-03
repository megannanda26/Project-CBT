@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Rekap Kehadiran Presensi</h1>
            <p class="text-sm text-slate-600 mt-1">Pantau riwayat absensi dan persentase kehadiran Anda pada seluruh ekskul yang diikuti.</p>
        </div>

        @if ($student && $enrolledExtracurriculars->isNotEmpty())
            <form method="GET" action="{{ route('student.attendances.index') }}" class="flex items-center gap-2">
                <label for="extracurricular_id" class="text-xs font-semibold text-slate-600 whitespace-nowrap">Filter Ekskul:</label>
                <select name="extracurricular_id" id="extracurricular_id" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Ekskul Aktif</option>
                    @foreach ($enrolledExtracurriculars as $ekskul)
                        <option value="{{ $ekskul->id }}" @selected($selectedExtracurricularId === $ekskul->id)>
                            {{ $ekskul->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if ($student && $enrolledExtracurriculars->isNotEmpty())
        {{-- Statistik Presensi Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tingkat Kehadiran</span>
                <div class="mt-2 flex items-baseline">
                    <span class="text-3xl font-extrabold text-indigo-600">{{ $summary['percentage'] }}%</span>
                </div>
                <span class="text-[11px] text-slate-400 mt-1">{{ $summary['total'] }} Total Pertemuan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Hadir</span>
                <div class="mt-2">
                    <span class="text-3xl font-extrabold text-emerald-700">{{ $summary['hadir'] }}</span>
                </div>
                <span class="text-[11px] text-slate-400 mt-1">Pertemuan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Izin</span>
                <div class="mt-2">
                    <span class="text-3xl font-extrabold text-blue-700">{{ $summary['izin'] }}</span>
                </div>
                <span class="text-[11px] text-slate-400 mt-1">Pertemuan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Sakit</span>
                <div class="mt-2">
                    <span class="text-3xl font-extrabold text-amber-700">{{ $summary['sakit'] }}</span>
                </div>
                <span class="text-[11px] text-slate-400 mt-1">Pertemuan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-xs font-semibold text-rose-600 uppercase tracking-wider">Alpa</span>
                <div class="mt-2">
                    <span class="text-3xl font-extrabold text-rose-700">{{ $summary['alpa'] }}</span>
                </div>
                <span class="text-[11px] text-slate-400 mt-1">Pertemuan</span>
            </div>
        </div>

        {{-- Tabel Riwayat Kehadiran --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h2 class="font-bold text-slate-800 text-base">Riwayat Absensi Pertemuan</h2>
                <span class="text-xs font-medium text-slate-500">
                    {{ $enrolledExtracurriculars->count() }} Ekskul Aktif
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-4 w-12">No</th>
                            <th class="px-6 py-4">Tanggal Pertemuan</th>
                            <th class="px-6 py-4">Ekstrakurikuler</th>
                            <th class="px-6 py-4">Materi / Agenda</th>
                            <th class="px-6 py-4 text-center">Status Kehadiran</th>
                            <th class="px-6 py-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($attendances as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-400 font-medium">
                                    {{ $attendances->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $item->activity && $item->activity->activity_date ? $item->activity->activity_date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $item->activity?->extracurricular?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $item->activity->title ?? '-' }}</div>
                                    <div class="text-xs text-slate-500 line-clamp-1">{{ $item->activity->description ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($item->status === 'hadir')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            ✓ Hadir
                                        </span>
                                    @elseif ($item->status === 'izin')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            Izin
                                        </span>
                                    @elseif ($item->status === 'sakit')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Sakit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                            ✕ Alpa
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">
                                    {{ $item->notes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada catatan presensi pertemuan yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
            <div class="text-4xl mb-3">📋</div>
            <h3 class="text-lg font-bold text-slate-800">Anda Belum Terdaftar di Ekskul</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                Untuk dapat melihat rekap presensi pertemuan, pastikan pendaftaran ekstrakurikuler Anda telah diterima oleh pembina/admin sekolah.
            </p>
            <div class="mt-6">
                <a href="{{ route('student.extracurriculars.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-colors">
                    Daftar Ekskul Sekarang
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
