@extends('layouts.app')

@section('content')
<div class="  min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header & Back Button --}}
    <div class="mb-6">
        <a href="{{ route('instructor.activities.index') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 inline-flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Agenda Kegiatan
        </a>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Lembar Presensi Pertemuan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Ekskul: <strong class="text-indigo-700">{{ $activity->extracurricular->name }}</strong> | 
                    Kegiatan: <strong>{{ $activity->title }}</strong> ({{ $activity->activity_date ? $activity->activity_date->format('d F Y') : '-' }})
                </p>
            </div>
            <div class="flex items-center space-x-2">
                @if ($students->isNotEmpty())
                    <button type="button" onclick="setAllHadir()"
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors shadow-sm">
                        ✓ Tandai Semua Hadir
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Flash Message Success --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Detail Catatan Pertemuan --}}
    @if ($activity->description)
        <div class="mb-6 p-4 rounded-xl bg-indigo-50/50 border border-indigo-100 text-xs text-indigo-950">
            <span class="font-bold text-indigo-900">Materi / Rincian Kegiatan:</span> {{ $activity->description }}
        </div>
    @endif

    {{-- Form Presensi --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('instructor.attendances.store', $activity->id) }}" method="POST">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-4 w-12">No</th>
                            <th class="px-6 py-4">Data Siswa</th>
                            <th class="px-6 py-4 text-center">Kehadiran</th>
                            <th class="px-6 py-4">Catatan / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $index => $student)
                            @php
                                $existing = $attendances->get($student->id);
                                $currentStatus = $existing ? $existing->status : 'hadir';
                                $currentNotes = $existing ? $existing->notes : '';
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-400 font-medium">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $student->full_name }}</div>
                                    <div class="text-xs text-slate-500">NIS: {{ $student->nis }} | Kelas: {{ $student->grade_class }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-3 text-xs">
                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="hadir"
                                                class="text-emerald-600 focus:ring-emerald-500 status-hadir"
                                                {{ $currentStatus === 'hadir' ? 'checked' : '' }}>
                                            <span class="font-medium text-emerald-800">Hadir</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="izin"
                                                class="text-blue-600 focus:ring-blue-500"
                                                {{ $currentStatus === 'izin' ? 'checked' : '' }}>
                                            <span class="font-medium text-blue-800">Izin</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="sakit"
                                                class="text-amber-600 focus:ring-amber-500"
                                                {{ $currentStatus === 'sakit' ? 'checked' : '' }}>
                                            <span class="font-medium text-amber-800">Sakit</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="alpa"
                                                class="text-rose-600 focus:ring-rose-500"
                                                {{ $currentStatus === 'alpa' ? 'checked' : '' }}>
                                            <span class="font-medium text-rose-800">Alpa</span>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <input type="text" name="attendances[{{ $student->id }}][notes]"
                                        value="{{ old("attendances.{$student->id}.notes", $currentNotes) }}"
                                        placeholder="Catatan tambahan (opsional)..."
                                        class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada siswa yang aktif (disetujui) di ekstrakurikuler {{ $activity->extracurricular->name }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($students->isNotEmpty())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('instructor.activities.index') }}"
                        class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        Simpan Data Presensi
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>

@push('scripts')
<script>
    function setAllHadir() {
        const hadirRadios = document.querySelectorAll('.status-hadir');
        hadirRadios.forEach(radio => radio.checked = true);
    }
</script>
@endpush
@endsection
