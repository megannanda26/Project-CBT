@extends('layouts.app')

@section('content')
<div class="max-w-7xl min-h-[90vh] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Dashboard Administrator</h1>
        <p class="text-sm text-slate-600 mt-1">Selamat datang di panel pengelolaan SIM Ekstrakurikuler.</p>
    </div>

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Ekskul</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalExtracurriculars }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Siswa</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalStudents }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Pembina</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalInstructors }}</p>
            </div>
        </div>

        <a href="{{ route('admin.achievements.index') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4 hover:shadow-md transition-shadow">
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Total Prestasi</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalAchievements }}</p>
            </div>
        </a>
    </div>

    {{-- Grafik Data Ekstrakurikuler & Siswa --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-800">Siswa Aktif per Ekstrakurikuler</h2>
                <p class="text-sm text-slate-600 mt-1">Jumlah siswa berstatus diterima pada setiap ekstrakurikuler.</p>
            </div>

            @if (count($chartData['studentsPerExtracurricular']['labels']) > 0)
                <div class="relative h-80">
                    <canvas id="students-per-extracurricular-chart" role="img"
                        aria-label="Grafik siswa aktif per ekstrakurikuler"></canvas>
                </div>
            @else
                <div class="h-80 flex items-center justify-center text-sm text-slate-500">
                    Belum ada data ekstrakurikuler.
                </div>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-800">Distribusi Status Pendaftaran</h2>
                <p class="text-sm text-slate-600 mt-1">Komposisi status pendaftaran seluruh siswa.</p>
            </div>

            @if (array_sum($chartData['registrationStatus']['values']) > 0)
                <div class="relative h-80">
                    <canvas id="registration-status-chart" role="img"
                        aria-label="Grafik distribusi status pendaftaran siswa"></canvas>
                </div>
            @else
                <div class="h-80 flex items-center justify-center text-sm text-slate-500">
                    Belum ada data pendaftaran siswa.
                </div>
            @endif
        </div>
    </div>

    {{-- Info Card --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 mb-2">Aksi Cepat Manajemen</h2>
        <p class="text-sm text-slate-600 mb-4">Akses cepat ke seluruh modul operasional SIM Ekstrakurikuler.</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.extracurriculars.index') }}"
                class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors shadow-sm">
                📁 Kelola Ekstrakurikuler
            </a>
            <a href="{{ route('admin.registrations.index') }}"
                class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors shadow-sm">
                👥 Verifikasi Pendaftaran Siswa
            </a>
            <a href="{{ route('admin.achievements.index') }}"
                class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors shadow-sm">
                🏆 Kelola Prestasi Ekskul
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chartData = @json($chartData);

        if (typeof Chart === 'undefined') {
            console.warn('Chart.js gagal dimuat, grafik dashboard tidak ditampilkan.');
            return;
        }

        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#475569';

        const studentsPerExtracurricularCanvas = document.getElementById('students-per-extracurricular-chart');

        if (studentsPerExtracurricularCanvas) {
            new Chart(studentsPerExtracurricularCanvas, {
                type: 'bar',
                data: {
                    labels: chartData.studentsPerExtracurricular.labels,
                    datasets: [{
                        label: 'Siswa aktif',
                        data: chartData.studentsPerExtracurricular.values,
                        backgroundColor: '#6366f1',
                        hoverBackgroundColor: '#4f46e5',
                        borderRadius: 8,
                        maxBarThickness: 48,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => ` ${context.parsed.y} siswa`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { maxRotation: 45, minRotation: 0 },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: '#e2e8f0' },
                        },
                    },
                },
            });
        }

        const registrationStatusCanvas = document.getElementById('registration-status-chart');

        if (registrationStatusCanvas) {
            new Chart(registrationStatusCanvas, {
                type: 'doughnut',
                data: {
                    labels: chartData.registrationStatus.labels,
                    datasets: [{
                        data: chartData.registrationStatus.values,
                        backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#6366f1'],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 16 },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const total = context.dataset.data.reduce((sum, value) => sum + value, 0);
                                    const percentage = total > 0 ? Math.round((context.parsed / total) * 100) : 0;

                                    return ` ${context.label}: ${context.parsed} siswa (${percentage}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }
    });
</script>
@endpush
