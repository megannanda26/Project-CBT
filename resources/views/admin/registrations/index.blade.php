@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Verifikasi Pendaftaran Siswa</h1>
            <p class="text-sm text-slate-600 mt-1">Tinjau dan kelola pengajuan pendaftaran ekstrakurikuler dari siswa.</p>
        </div>
    </div>

    {{-- Flash Message Success --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Status Tabs & Ekskul --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap gap-2" id="status-tabs">
            <button type="button" data-status=""
                class="status-tab px-4 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center space-x-1.5 {{ empty($status) ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Semua Pendaftaran</span>
                <span class="status-badge px-2 py-0.5 rounded-full text-[10px] {{ empty($status) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $counts['all'] }}
                </span>
            </button>

            <button type="button" data-status="pending"
                class="status-tab px-4 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center space-x-1.5 {{ $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Menunggu (Pending)</span>
                <span class="status-badge px-2 py-0.5 rounded-full text-[10px] {{ $status === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 font-bold' }}">
                    {{ $counts['pending'] }}
                </span>
            </button>

            <button type="button" data-status="accepted"
                class="status-tab px-4 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center space-x-1.5 {{ $status === 'accepted' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Diterima</span>
                <span class="status-badge px-2 py-0.5 rounded-full text-[10px] {{ $status === 'accepted' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800 font-bold' }}">
                    {{ $counts['accepted'] }}
                </span>
            </button>

            <button type="button" data-status="rejected"
                class="status-tab px-4 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center space-x-1.5 {{ $status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Ditolak</span>
                <span class="status-badge px-2 py-0.5 rounded-full text-[10px] {{ $status === 'rejected' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800 font-bold' }}">
                    {{ $counts['rejected'] }}
                </span>
            </button>

            <button type="button" data-status="exit_request"
                class="status-tab px-4 py-2 rounded-xl text-xs font-semibold transition-colors flex items-center space-x-1.5 {{ $status === 'exit_request' ? 'bg-orange-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>Mengajukan Keluar</span>
                <span class="status-badge px-2 py-0.5 rounded-full text-[10px] {{ $status === 'exit_request' ? 'bg-white/20 text-white' : 'bg-orange-100 text-orange-800 font-bold' }}">
                    {{ $counts['exit_request'] }}
                </span>
            </button>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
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

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <table id="registrations-table" class="w-full text-left text-sm text-slate-700">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Data Siswa</th>
                    <th>Ekskul yang Dipilih</th>
                    <th>Waktu Daftar</th>
                    <th>Alasan Siswa</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi Verifikasi</th>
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
            let currentStatus = @json($status);

            const table = $('#registrations-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.registrations.index')),
                    data: function (d) {
                        d.status = currentStatus;
                        d.extracurricular_id = $('#filter-ekskul').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '60px' },
                    { data: 'student_data', name: 'full_name' },
                    { data: 'extracurricular_data', name: 'extracurricular_id', orderable: false, searchable: false },
                    { data: 'registered_at_formatted', name: 'registered_at' },
                    { data: 'reason_data', name: 'registration_reason', orderable: false, searchable: false },
                    { data: 'status_badge', name: 'registration_status', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[3, 'desc']],
                pageLength: 10,
                language: window.adminDataTableLanguage
            });

            const tabStyles = {
                '': { active: 'bg-indigo-600 text-white', inactive: 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50', badge: 'bg-slate-100 text-slate-700' },
                'pending': { active: 'bg-amber-600 text-white', inactive: 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50', badge: 'bg-amber-100 text-amber-800 font-bold' },
                'accepted': { active: 'bg-emerald-600 text-white', inactive: 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50', badge: 'bg-emerald-100 text-emerald-800 font-bold' },
                'rejected': { active: 'bg-rose-600 text-white', inactive: 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50', badge: 'bg-rose-100 text-rose-800 font-bold' },
                'exit_request': { active: 'bg-orange-600 text-white', inactive: 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50', badge: 'bg-orange-100 text-orange-800 font-bold' }
            };

            const updateStatusTabs = () => {
                $('.status-tab').each(function () {
                    const key = $(this).data('status') || '';
                    const style = tabStyles[key];
                    const isActive = key === (currentStatus || '');

                    $(this).removeClass('bg-indigo-600 bg-amber-600 bg-emerald-600 bg-rose-600 bg-orange-600 text-white bg-white border border-slate-200 text-slate-600 hover:bg-slate-50');
                    $(this).addClass(isActive ? style.active : style.inactive);

                    const badge = $(this).find('.status-badge');
                    badge.removeClass('bg-white/20 text-white bg-slate-100 text-slate-700 bg-amber-100 text-amber-800 bg-emerald-100 text-emerald-800 bg-rose-100 text-rose-800 bg-orange-100 text-orange-800 font-bold');
                    badge.addClass(isActive ? 'bg-white/20 text-white' : style.badge);
                });

                // export removed
            };

            updateStatusTabs();

            $('.status-tab').on('click', function () {
                currentStatus = $(this).data('status') || null;
                updateStatusTabs();
                table.ajax.reload();
            });

            $('#filter-ekskul').on('change', function () {
                table.ajax.reload();
            });

            $('#filter-reset').on('click', function () {
                currentStatus = null;
                $('#filter-ekskul').val('');
                updateStatusTabs();
                table.search('').draw();
            });
        });
    </script>
@endpush
