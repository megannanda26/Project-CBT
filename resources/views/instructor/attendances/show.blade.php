@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition-colors shadow-sm cursor-pointer">
                        Tandai Semua Hadir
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

    {{-- Filter Siswa Presensi --}}
    @if ($students->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2 flex-1">
                    {{-- Cari Nama / NIS --}}
                    <div class="relative flex-1 min-w-[200px] max-w-xs">
                        <input type="text" id="filter-search" value="{{ $filters['search'] }}"
                            placeholder="Cari nama atau NIS siswa..."
                            class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>

                    {{-- Filter Kelas --}}
                    <select id="filter-kelas"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Kelas</option>
                        @foreach ($gradeClasses as $gradeClass)
                            <option value="{{ $gradeClass }}" @selected($filters['grade_class'] === $gradeClass)>{{ $gradeClass }}</option>
                        @endforeach
                    </select>

                    {{-- Filter Jenis Kelamin --}}
                    <select id="filter-gender"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Gender</option>
                        <option value="L" @selected($filters['gender'] === 'L')>Laki-laki (L)</option>
                        <option value="P" @selected($filters['gender'] === 'P')>Perempuan (P)</option>
                    </select>

                    {{-- Filter Status Kehadiran --}}
                    <select id="filter-status"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="hadir" @selected($filters['status'] === 'hadir')>Hadir</option>
                        <option value="izin" @selected($filters['status'] === 'izin')>Izin</option>
                        <option value="sakit" @selected($filters['status'] === 'sakit')>Sakit</option>
                        <option value="alpa" @selected($filters['status'] === 'alpa')>Alpa</option>
                    </select>

                    <button type="button" id="filter-reset"
                        class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors whitespace-nowrap cursor-pointer">
                        Reset
                    </button>
                </div>

                <div class="text-xs text-slate-500 font-medium whitespace-nowrap">
                    Menampilkan <strong id="visible-students-count" class="text-slate-900">{{ $students->count() }}</strong> dari <strong>{{ $students->count() }}</strong> siswa
                </div>
            </div>
        </div>
    @endif

    {{-- Form Presensi --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('instructor.attendances.store', $activity->id) }}" method="POST">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-700" id="attendance-sheet-table">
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
                            <tr data-attendance-row
                                data-search="{{ strtolower($student->full_name . ' ' . $student->nis) }}"
                                data-grade="{{ $student->grade_class }}"
                                data-gender="{{ $student->gender }}"
                                data-status="{{ $currentStatus }}"
                                class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-400 font-medium row-number">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $student->full_name }}</div>
                                    <div class="text-xs text-slate-500">
                                        NIS: {{ $student->nis }} | Kelas: {{ $student->grade_class }} | {{ $student->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-3 text-xs">
                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="hadir"
                                                class="text-emerald-600 focus:ring-emerald-500 status-radio status-hadir"
                                                {{ $currentStatus === 'hadir' ? 'checked' : '' }}>
                                            <span class="font-medium text-emerald-800">Hadir</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="izin"
                                                class="text-blue-600 focus:ring-blue-500 status-radio"
                                                {{ $currentStatus === 'izin' ? 'checked' : '' }}>
                                            <span class="font-medium text-blue-800">Izin</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="sakit"
                                                class="text-amber-600 focus:ring-amber-500 status-radio"
                                                {{ $currentStatus === 'sakit' ? 'checked' : '' }}>
                                            <span class="font-medium text-amber-800">Sakit</span>
                                        </label>

                                        <label class="flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="alpa"
                                                class="text-rose-600 focus:ring-rose-500 status-radio"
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

                        @if ($students->isNotEmpty())
                            <tr id="no-filtered-students-row" class="hidden">
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-xs sm:text-sm">
                                    Tidak ada siswa yang cocok dengan pencarian atau filter yang dipilih.
                                </td>
                            </tr>
                        @endif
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
                        class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors cursor-pointer">
                        Simpan Data Presensi
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>

@push('scripts')
<script>
    function applyAttendanceFilters() {
        const searchVal = (document.getElementById('filter-search')?.value || '').trim().toLowerCase();
        const gradeVal = document.getElementById('filter-kelas')?.value || '';
        const genderVal = document.getElementById('filter-gender')?.value || '';
        const statusVal = document.getElementById('filter-status')?.value || '';

        const rows = document.querySelectorAll('[data-attendance-row]');
        const emptyFilterRow = document.getElementById('no-filtered-students-row');
        const visibleCountEl = document.getElementById('visible-students-count');

        let visibleCount = 0;

        rows.forEach((row) => {
            const matchSearch = !searchVal || (row.dataset.search || '').includes(searchVal);
            const matchGrade = !gradeVal || row.dataset.grade === gradeVal;
            const matchGender = !genderVal || row.dataset.gender === genderVal;
            const matchStatus = !statusVal || row.dataset.status === statusVal;

            const isVisible = matchSearch && matchGrade && matchGender && matchStatus;
            row.classList.toggle('hidden', !isVisible);

            if (isVisible) {
                visibleCount++;
                const numCell = row.querySelector('.row-number');
                if (numCell) {
                    numCell.textContent = visibleCount;
                }
            }
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = visibleCount;
        }

        if (emptyFilterRow) {
            emptyFilterRow.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function setAllHadir() {
        const visibleRows = document.querySelectorAll('[data-attendance-row]:not(.hidden)');
        visibleRows.forEach((row) => {
            const hadirRadio = row.querySelector('.status-hadir');
            if (hadirRadio) {
                hadirRadio.checked = true;
                row.dataset.status = 'hadir';
            }
        });
        applyAttendanceFilters();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('filter-search');
        const gradeSelect = document.getElementById('filter-kelas');
        const genderSelect = document.getElementById('filter-gender');
        const statusSelect = document.getElementById('filter-status');
        const resetBtn = document.getElementById('filter-reset');

        if (searchInput) {
            searchInput.addEventListener('input', applyAttendanceFilters);
        }
        [gradeSelect, genderSelect, statusSelect].forEach((el) => {
            if (el) {
                el.addEventListener('change', applyAttendanceFilters);
            }
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (gradeSelect) gradeSelect.value = '';
                if (genderSelect) genderSelect.value = '';
                if (statusSelect) statusSelect.value = '';
                applyAttendanceFilters();
            });
        }

        document.querySelectorAll('.status-radio').forEach((radio) => {
            radio.addEventListener('change', function () {
                const row = this.closest('[data-attendance-row]');
                if (row && this.checked) {
                    row.dataset.status = this.value;
                    applyAttendanceFilters();
                }
            });
        });

        applyAttendanceFilters();
    });
</script>
@endpush
@endsection
