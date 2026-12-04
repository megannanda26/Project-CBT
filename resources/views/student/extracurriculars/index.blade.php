@extends('layouts.app')

@section('content')
<div class="min-h-[90vh] max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header Section & Filter Kategori --}}
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Katalog Pilihan Ekstrakurikuler</h1>
            <p class="text-sm text-slate-600 mt-1">Jelajahi dan lengkapi kewajiban ekstrakurikuler sesuai tingkat kelas dan kategori.</p>
        </div>

        <form method="GET" action="{{ route('student.extracurriculars.index') }}" class="flex flex-wrap items-center gap-2.5 self-start lg:self-auto">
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

            @if ($subCategories->isNotEmpty())
                <select name="sub_category" id="sub_category" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-700 shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900 cursor-pointer">
                    <option value="">Semua Sub-Kategori</option>
                    @foreach ($subCategories as $subCategoryOption)
                        <option value="{{ $subCategoryOption }}" @selected($selectedSubCategory === $subCategoryOption)>
                            {{ $subCategoryOption }}
                        </option>
                    @endforeach
                </select>
            @endif

            @if ($selectedCategory || $selectedSubCategory)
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
    @error('registration_reason')
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            {{ $message }}
        </div>
    @enderror

    {{-- Ringkasan Kelengkapan Ekskul Wajib Siswa --}}
    @if ($student)
        @php
            $fulfilledCount = collect($checklist)->where('fulfilled', true)->count();
            $targetCount = $student->expectedMandatoryCount();
        @endphp
        <div class="mb-8 p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Status Kewajiban Ekstrakurikuler Anda</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kelas: <strong>{{ $student->grade_class }}</strong> ·
                        {{ $student->gender === 'P' ? 'Siswi Perempuan (Target: 4 Ekskul)' : 'Siswa Laki-laki (Target: 3 Ekskul)' }}
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $fulfilledCount >= $targetCount ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-50 text-blue-900 border border-blue-200' }}">
                    {{ $fulfilledCount }} / {{ $targetCount }} Terpenuhi
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($checklist as $slot)
                    @php
                        $slotEnrollment = $slot['enrollment'];
                        $slotEkskul = $slotEnrollment?->extracurricular;
                        $slotStatus = $slotEnrollment?->registration_status;
                    @endphp
                    <div class="p-3 rounded-xl border {{ $slotStatus === 'accepted' ? 'bg-emerald-50/70 border-emerald-200' : ($slotStatus === 'pending' ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200') }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold text-slate-700">{{ $slot['label'] }}</span>
                            @if ($slotStatus === 'accepted')
                                <span class="text-[10px] font-bold text-emerald-700"> Aktif</span>
                            @elseif ($slotStatus === 'pending')
                                <span class="text-[10px] font-bold text-amber-700"> Pending</span>
                            @elseif ($slotStatus === 'exit_request')
                                <span class="text-[10px] font-bold text-orange-700"> Keluar</span>
                            @else
                                <span class="text-[10px] font-semibold text-slate-400">Belum</span>
                            @endif
                        </div>
                        <div class="mt-1 text-xs font-semibold text-slate-900 truncate">
                            {{ $slotEkskul?->name ?? 'Belum dipilih' }}
                        </div>

                        @if ($slotStatus === 'pending' && $slotEkskul)
                            <form action="{{ route('student.extracurriculars.cancel', $slotEkskul->id) }}" method="POST" class="mt-2"
                                data-confirm="Apakah kamu yakin ingin membatalkan pengajuan pendaftaran ke {{ $slotEkskul->name }}?"
                                data-confirm-title="Batalkan Pengajuan?"
                                data-confirm-button="Ya, Batalkan"
                                data-confirm-variant="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-semibold text-rose-600 hover:underline cursor-pointer">
                                    Batalkan Pengajuan
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Grid of Extracurricular Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($extracurriculars as $ekskul)
        @php
            $enrollment = $enrollmentsByEkskul->get($ekskul->id);
            $status = $enrollment?->registration_status;
            $canApply = $eligibility[$ekskul->id]['allowed'] ?? true;
            $blockedReason = $eligibility[$ekskul->id]['reason'] ?? null;
        @endphp
        <div role="button" tabindex="0"
            data-extracurricular-card
            data-extracurricular='@json($ekskul->toModalPayload())'
            class="relative bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between hover:shadow-md hover:border-blue-300 hover:-translate-y-0.5 transition-all overflow-hidden cursor-pointer group focus:outline-none focus:ring-2 focus:ring-blue-900">
            {{-- Background Image dengan fade gradasi halus di bagian bawah --}}
            @if ($ekskul->image)
                <div class="absolute inset-x-0 top-0 h-44 pointer-events-none overflow-hidden z-0">
                    <img src="{{ Storage::url($ekskul->image) }}" alt="{{ $ekskul->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-b from-white/5 via-white/15 to-white"></div>
                </div>
            @endif

            {{-- Konten Utama Card --}}
            <div class="relative z-10 flex flex-col justify-between h-full">
                <div>
                    {{-- Spacer agar judul turun tepat ke bawah area gambar --}}
                    @if ($ekskul->image)
                        <div class="h-36"></div>
                    @endif

                    <h3 class="text-2xl font-bold text-slate-900 {{ $ekskul->image ? 'mt-2' : '' }} group-hover:text-blue-900 transition-colors">{{ $ekskul->name }}</h3>

                    {{-- Info Jadwal + Tag Category & Pembina + Tag Sub Category --}}
                    <div class="mt-1 space-y-2 text-xs sm:text-sm text-slate-600 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate"><strong>Jadwal:</strong> {{ $ekskul->schedule }}</span>
                            @if ($ekskul->category)
                                <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-900 border border-blue-200">
                                    {{ $ekskul->category }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate"><strong>Pembina:</strong> {{ $ekskul->instructor->name ?? 'Belum ditentukan' }}</span>
                            @if ($ekskul->sub_category)
                                <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $ekskul->sub_category }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Action Button (hanya untuk siswa login) --}}
                @if (auth()->check() && auth()->user()->isStudent())
                    <div class="mt-2 pt-4 border-t border-slate-100">
                        @if ($status === 'accepted')
                            <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-emerald-100 text-emerald-800 cursor-default">
                                Anda Sudah Terdaftar
                            </button>
                        @elseif ($status === 'pending')
                            <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-amber-100 text-amber-800 cursor-default">
                                Menunggu Persetujuan
                            </button>
                        @elseif ($status === 'exit_request')
                            <button disabled class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-orange-100 text-orange-800 cursor-default">
                                Pengajuan Keluar Diproses
                            </button>
                        @elseif (! $canApply)
                            <button disabled title="{{ $blockedReason }}"
                                class="w-full py-2.5 px-4 text-xs font-semibold rounded-xl bg-slate-100 text-slate-500 cursor-not-allowed">
                                {{ $blockedReason }}
                            </button>
                        @else
                            <button type="button"
                                data-open-apply-modal
                                data-apply-url="{{ route('student.extracurriculars.apply', $ekskul->id) }}"
                                data-ekskul-name="{{ $ekskul->name }}"
                                data-ekskul-category="{{ $ekskul->category }}"
                                class="w-full py-3 px-4 text-xs sm:text-sm font-semibold rounded-xl bg-[#1e3a8a] hover:bg-blue-900 text-white shadow-sm transition-colors flex items-center justify-center space-x-1 cursor-pointer">
                                <span>Daftar Ekstrakurikuler Ini</span>
                                <span>&rarr;</span>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-500">
                            {{ $ekskul->students_count ?? 0 }} Siswa Aktif
                        </span>
                        <span class="font-bold text-blue-900 group-hover:translate-x-0.5 transition-transform">
                            Lihat Detail &rarr;
                        </span>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 text-slate-500">
            @if ($selectedCategory || $selectedSubCategory)
                <p class="text-sm font-medium text-slate-700">
                    Belum ada ekstrakurikuler pada filter kategori yang dipilih.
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

{{-- Modal Alert Konfirmasi & Alasan Pendaftaran Ekskul --}}
@if (auth()->check() && auth()->user()->isStudent())
    <div id="apply-ekskul-modal" role="dialog" aria-modal="true" aria-labelledby="apply-ekskul-modal-title"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div data-close-apply-modal class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl p-6">
            <div class="flex items-start justify-between gap-4 pb-3 mb-4 border-b border-slate-100">
                <div>
                    <span id="apply-modal-category-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-900 border border-blue-200 mb-1.5">
                        Ekstrakurikuler
                    </span>
                    <h2 id="apply-ekskul-modal-title" class="text-lg font-bold text-slate-900">
                        Daftar ke <span id="apply-modal-ekskul-name" class="text-blue-900"></span>?
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Sertakan alasan atau motivasimu bergabung sebelum mengirim pengajuan.
                    </p>
                </div>
                <button type="button" data-close-apply-modal
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                    aria-label="Tutup modal pendaftaran">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="apply-ekskul-form" method="POST" action="#" class="space-y-4">
                @csrf
                <div>
                    <label for="registration_reason" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alasan Mendaftar <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="registration_reason" id="registration_reason" rows="3" required maxlength="500"
                        placeholder="Contoh: Ingin mengasah kemampuan bermain tim dan mengikuti kejuaraan antar sekolah..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-blue-900"></textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Maksimal 500 karakter · Ditinjau oleh pembina/admin sekolah.</p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-apply-modal
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('apply-ekskul-modal');
            const form = document.getElementById('apply-ekskul-form');
            const ekskulNameEl = document.getElementById('apply-modal-ekskul-name');
            const categoryBadgeEl = document.getElementById('apply-modal-category-badge');
            const reasonInput = document.getElementById('registration_reason');

            const closeApplyModal = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('[data-open-apply-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!modal || !form) return;
                    form.action = btn.getAttribute('data-apply-url');
                    if (ekskulNameEl) ekskulNameEl.textContent = btn.getAttribute('data-ekskul-name') || '';
                    if (categoryBadgeEl) categoryBadgeEl.textContent = btn.getAttribute('data-ekskul-category') || 'Ekstrakurikuler';
                    if (reasonInput) reasonInput.value = '';

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    setTimeout(() => reasonInput?.focus(), 50);
                });
            });

            document.querySelectorAll('[data-close-apply-modal]').forEach((el) => {
                el.addEventListener('click', closeApplyModal);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeApplyModal();
                }
            });
        });
    </script>
    @endpush
@endif

<x-extracurricular-detail-modal />
@endsection
