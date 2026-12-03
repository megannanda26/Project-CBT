@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Kelola Ekstrakurikuler</h1>
            <p class="text-sm text-slate-600 mt-1">Daftar seluruh ekstrakurikuler yang aktif di sekolah.</p>
        </div>
        <a href="{{ route('admin.extracurriculars.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Ekskul Baru
        </a>
    </div>

    {{-- Flash Message Success --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select id="filter-kategori"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>

            <select id="filter-sub-kategori"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Sub-Kategori</option>
                @foreach ($subCategories as $subCategory)
                    <option value="{{ $subCategory }}">{{ $subCategory }}</option>
                @endforeach
            </select>

            <select id="filter-jadwal"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Jadwal</option>
                @foreach ($schedules as $schedule)
                    <option value="{{ $schedule }}">{{ $schedule }}</option>
                @endforeach
            </select>

            <select id="filter-pembina"
                class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Semua Pembina</option>
                @foreach ($instructors as $instructor)
                    <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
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
        <table id="extracurriculars-table" class="w-full text-left text-sm text-slate-700">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Ekskul</th>
                    <th>Kategori</th>
                    <th>Jadwal Rutin</th>
                    <th>Pembina</th>
                    <th class="text-center">Siswa Terdaftar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = $('#extracurriculars-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.extracurriculars.index')),
                    data: function (d) {
                        d.category = $('#filter-kategori').val();
                        d.sub_category = $('#filter-sub-kategori').val();
                        d.schedule = $('#filter-jadwal').val();
                        d.instructor_id = $('#filter-pembina').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '60px' },
                    { data: 'name_with_description', name: 'name' },
                    { data: 'category_badge', name: 'category', orderable: false, searchable: false },
                    { data: 'schedule', name: 'schedule', orderable: false },
                    { data: 'instructor_badge', name: 'instructor_id', orderable: false, searchable: false },
                    { data: 'students_total', name: 'students_count', orderable: true, searchable: false, className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'asc']],
                pageLength: 10,
                language: window.adminDataTableLanguage
            });

            $('#filter-kategori, #filter-sub-kategori, #filter-jadwal, #filter-pembina').on('change', function () {
                table.ajax.reload();
            });

            $('#filter-reset').on('click', function () {
                $('#filter-kategori').val('');
                $('#filter-sub-kategori').val('');
                $('#filter-jadwal').val('');
                $('#filter-pembina').val('');
                table.search('').draw();
            });
        });
    </script>
@endpush
