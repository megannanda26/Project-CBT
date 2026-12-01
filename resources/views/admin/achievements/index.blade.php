@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Kelola Prestasi Ekskul</h1>
            <p class="text-sm text-slate-600 mt-1">Dokumentasi raihan kejuaraan dan penghargaan yang diraih ekstrakurikuler.</p>
        </div>
        <a href="{{ route('admin.achievements.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Catat Prestasi Baru
        </a>
    </div>

    {{-- Flash Message Success --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
            {{ session('success') }}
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

            <select id="filter-tingkat"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Tingkat</option>
                @foreach ($levels as $level)
                    <option value="{{ $level }}">{{ $level }}</option>
                @endforeach
            </select>

            <select id="filter-juara"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Peringkat</option>
                @foreach ($ranks as $rank)
                    <option value="{{ $rank }}">{{ $rank }}</option>
                @endforeach
            </select>

            <button type="button" id="filter-reset"
                class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors whitespace-nowrap">
                Reset
            </button>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <table id="achievements-table" class="w-full text-left text-sm text-slate-700">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Ekskul</th>
                    <th>Nama Kejuaraan</th>
                    <th class="text-center">Tingkat</th>
                    <th class="text-center">Peringkat / Juara</th>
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
            const table = $('#achievements-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.achievements.data')),
                    data: function (d) {
                        d.extracurricular_id = $('#filter-ekskul').val();
                        d.level = $('#filter-tingkat').val();
                        d.rank = $('#filter-juara').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '60px' },
                    { data: 'achieved_date_formatted', name: 'achieved_date' },
                    { data: 'extracurricular_badge', name: 'extracurricular_id', orderable: false, searchable: false },
                    { data: 'event_with_description', name: 'event_name' },
                    { data: 'level_badge', name: 'level', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'rank_badge', name: 'rank', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'desc']],
                pageLength: 10,
                language: window.adminDataTableLanguage
            });

            $('#filter-ekskul, #filter-tingkat, #filter-juara').on('change', function () {
                table.ajax.reload();
            });

            $('#filter-reset').on('click', function () {
                $('#filter-ekskul').val('');
                $('#filter-tingkat').val('');
                $('#filter-juara').val('');
                table.search('').draw();
            });
        });
    </script>
@endpush
