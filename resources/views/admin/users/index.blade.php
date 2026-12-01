@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Kelola Akun Pengguna</h1>
            <p class="text-sm text-slate-600 mt-1">Manajemen akun Siswa dan Instruktur, tambah manual, reset password, dan import Excel.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.import.form') }}"
                class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                Import Excel
            </a>
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Akun
            </a>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if (session('warning'))
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-800 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>⚠️</span>
                <span>{{ session('warning') }}</span>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✕</span>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 mb-6">
        <div class="flex flex-col lg:flex-row gap-4 justify-between items-stretch lg:items-center">
            {{-- Role Filter Tabs --}}
            <div class="inline-flex rounded-xl bg-slate-100 p-1" id="role-tabs">
                <button type="button" data-role=""
                    class="role-tab px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-colors">
                    Semua ({{ $counts['all'] }})
                </button>
                <button type="button" data-role="student"
                    class="role-tab px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-colors">
                    Siswa ({{ $counts['student'] }})
                </button>
                <button type="button" data-role="instructor"
                    class="role-tab px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-colors">
                    Instruktur ({{ $counts['instructor'] }})
                </button>
            </div>

            {{-- Dropdown Filters --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <select id="filter-kelas"
                    class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Kelas</option>
                    @foreach ($gradeClasses as $gradeClass)
                        <option value="{{ $gradeClass }}">{{ $gradeClass }}</option>
                    @endforeach
                </select>

                <select id="filter-ekskul"
                    class="px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Ekskul</option>
                    @foreach ($extracurriculars as $extracurricular)
                        <option value="{{ $extracurricular->id }}">{{ $extracurricular->name }}</option>
                    @endforeach
                </select>

                <button type="button" id="filter-reset"
                    class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors whitespace-nowrap">
                    Reset
                </button>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <table id="users-table" class="w-full text-left text-sm text-slate-700">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Kelas</th>
                    <th>Ekskul</th>
                    <th>Jenis Kelamin</th>
                    <th>Role</th>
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
            let currentRole = @json($role);

            const table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.users.data')),
                    data: function (d) {
                        d.role = currentRole;
                        d.grade_class = $('#filter-kelas').val();
                        d.extracurricular_id = $('#filter-ekskul').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '60px' },
                    { data: 'name_with_nis', name: 'name' },
                    { data: 'grade_class', name: 'grade_class', orderable: false, searchable: false },
                    { data: 'extracurricular_name', name: 'extracurricular_name', orderable: false, searchable: false },
                    { data: 'gender', name: 'gender', orderable: false, searchable: false },
                    { data: 'role_badge', name: 'role', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'asc']],
                pageLength: 15,
                language: window.adminDataTableLanguage
            });

            const updateRoleTabs = () => {
                $('.role-tab').each(function () {
                    const isActive = ($(this).data('role') || '') === (currentRole || '');

                    $(this).toggleClass('bg-white text-indigo-700 shadow-sm', isActive);
                    $(this).toggleClass('text-slate-600 hover:text-slate-900', !isActive);
                });
            };

            updateRoleTabs();

            $('.role-tab').on('click', function () {
                currentRole = $(this).data('role') || null;
                updateRoleTabs();
                table.ajax.reload();
            });

            $('#filter-kelas, #filter-ekskul').on('change', function () {
                table.ajax.reload();
            });

            $('#filter-reset').on('click', function () {
                currentRole = null;
                $('#filter-kelas').val('');
                $('#filter-ekskul').val('');
                updateRoleTabs();
                table.search('').draw();
            });
        });
    </script>
@endpush
