@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Agenda Kegiatan & Presensi</h1>
            <p class="text-sm text-slate-600 mt-1">Kelola jadwal pertemuan dan absensi siswa untuk ekskul yang Anda bina.</p>
        </div>
        <a href="{{ route('instructor.activities.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Pertemuan Baru
        </a>
    </div>

    {{-- Flash Message --}}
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

    {{-- Filter Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select id="filter-ekskul"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Ekskul</option>
                @foreach ($extracurriculars as $extracurricular)
                    <option value="{{ $extracurricular->id }}">{{ $extracurricular->name }}</option>
                @endforeach
            </select>

            <select id="filter-status"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Status</option>
                <option value="sudah">Sudah Diabsen</option>
                <option value="belum">Belum Diabsen</option>
            </select>

            <button type="button" id="filter-reset"
                class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors whitespace-nowrap">
                Reset
            </button>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <table id="activities-table" class="w-full text-left text-sm text-slate-700">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Ekskul</th>
                    <th>Judul Pertemuan & Materi</th>
                    <th class="text-center">Rekap Presensi</th>
                    <th class="text-center">Export</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
    @include('admin.partials.datatables-styles')
@endpush

@push('scripts')
    @include('admin.partials.datatables-libraries')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = $('#activities-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('instructor.activities.data')),
                    data: function (d) {
                        d.extracurricular_id = $('#filter-ekskul').val();
                        d.attendance_status = $('#filter-status').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '60px' },
                    { data: 'activity_date_formatted', name: 'activity_date' },
                    { data: 'extracurricular_badge', name: 'extracurricular_id', orderable: false, searchable: false },
                    { data: 'title_with_description', name: 'title' },
                    { data: 'rekap', name: 'attendances_count', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'export', name: 'export', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'desc']],
                pageLength: 10,
                language: window.adminDataTableLanguage
            });

            $('#filter-ekskul, #filter-status').on('change', function () {
                table.ajax.reload();
            });

            $('#filter-reset').on('click', function () {
                $('#filter-ekskul').val('');
                $('#filter-status').val('');
                table.search('').draw();
            });
        });
    </script>
@endpush
