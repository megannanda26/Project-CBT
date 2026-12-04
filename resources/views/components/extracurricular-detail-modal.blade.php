@props([
    'showCatalogLink' => false,
])

{{-- Modal Detail Ekstrakurikuler --}}
<div id="extracurricular-detail-modal" role="dialog" aria-modal="true" aria-labelledby="extracurricular-modal-title"
    aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4">

    {{-- Backdrop --}}
    <div data-close-extracurricular-modal class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    {{-- Panel --}}
    <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-2xl">
        {{-- Tombol Tutup Pojok Kanan Atas --}}
        <button type="button" data-close-extracurricular-modal
            class="absolute top-4 right-4 z-20 p-2 rounded-xl bg-white/90 hover:bg-white text-slate-500 hover:text-slate-800 border border-slate-200 shadow-sm transition-colors cursor-pointer"
            aria-label="Tutup detail ekstrakurikuler">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Gambar Sampul Ekstrakurikuler (Jika Ada) --}}
        <div id="extracurricular-modal-image-wrapper" class="hidden w-full max-h-72 overflow-hidden bg-slate-100 border-b border-slate-200">
            <img id="extracurricular-modal-image" src="#" alt="Foto Ekstrakurikuler"
                class="w-full max-h-72 object-cover object-center">
        </div>

        <div class="p-6 sm:p-7 space-y-6">
            {{-- Header Badges & Nama Ekstrakurikuler --}}
            <div>
                <div class="flex flex-wrap items-center gap-2 pr-10 mb-3">
                    <span id="extracurricular-modal-category"
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200">
                    </span>
                    <span id="extracurricular-modal-subcategory"
                        class="hidden items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    </span>
                    <span id="extracurricular-modal-members"
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        0 Siswa Aktif
                    </span>
                </div>

                <h2 id="extracurricular-modal-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug"></h2>
            </div>

            {{-- Info Ringkas Jadwal & Pembina --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        Jadwal Rutin
                    </div>
                    <div id="extracurricular-modal-schedule" class="text-sm font-semibold text-slate-800 mt-1"></div>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        Pembina
                    </div>
                    <div id="extracurricular-modal-instructor" class="text-sm font-semibold text-slate-800 mt-1"></div>
                </div>
            </div>

            {{-- Deskripsi Lengkap --}}
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                    Deskripsi
                </h3>
                <p id="extracurricular-modal-description" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></p>
            </div>

            {{-- Daftar Prestasi Ekstrakurikuler --}}
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-sm font-bold text-slate-900">
                        Prestasi Ekstrakurikuler
                    </h3>
                    <span id="extracurricular-modal-achievements-badge"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        0 Prestasi
                    </span>
                </div>

                <div id="extracurricular-modal-achievements-list" class="space-y-2.5"></div>

                <div id="extracurricular-modal-achievements-empty"
                    class="hidden py-4 px-4 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                    Belum ada catatan prestasi pada ekstrakurikuler ini.
                </div>
            </div>

            {{-- Footer Aksi --}}
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div id="extracurricular-modal-status-info" class="text-xs font-semibold text-slate-500"></div>

                <div class="flex flex-wrap items-center justify-end gap-2.5 ml-auto">
                    <button type="button" data-close-extracurricular-modal
                        class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                        Tutup
                    </button>

                    <button type="button" id="extracurricular-modal-apply-btn"
                        class="hidden px-5 py-2.5 rounded-xl bg-[#1e3a8a] hover:bg-blue-900 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                        Daftar Ekstrakurikuler Ini &rarr;
                    </button>

                    @if ($showCatalogLink)
                        <a id="extracurricular-modal-catalog-link" href="{{ route('student.extracurriculars.index') }}"
                            class="inline-flex items-center px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition-colors">
                            {{ auth()->check() && auth()->user()->isStudent() ? 'Daftar di Katalog' : 'Lihat di Katalog' }} &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('extracurricular-detail-modal');
            if (!modal) return;

            const imgWrapper = document.getElementById('extracurricular-modal-image-wrapper');
            const imgEl = document.getElementById('extracurricular-modal-image');
            const categoryEl = document.getElementById('extracurricular-modal-category');
            const subCategoryEl = document.getElementById('extracurricular-modal-subcategory');
            const membersEl = document.getElementById('extracurricular-modal-members');
            const titleEl = document.getElementById('extracurricular-modal-title');
            const scheduleEl = document.getElementById('extracurricular-modal-schedule');
            const instructorEl = document.getElementById('extracurricular-modal-instructor');
            const descEl = document.getElementById('extracurricular-modal-description');
            const achievementsBadgeEl = document.getElementById('extracurricular-modal-achievements-badge');
            const achievementsListEl = document.getElementById('extracurricular-modal-achievements-list');
            const achievementsEmptyEl = document.getElementById('extracurricular-modal-achievements-empty');
            const statusInfoEl = document.getElementById('extracurricular-modal-status-info');
            const modalApplyBtn = document.getElementById('extracurricular-modal-apply-btn');
            const catalogLinkEl = document.getElementById('extracurricular-modal-catalog-link');

            let activeCardApplyButton = null;

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                activeCardApplyButton = null;
            };

            const openModalWithPayload = (payload, sourceCard) => {
                if (!payload) return;

                if (payload.image_url) {
                    imgEl.src = payload.image_url;
                    imgEl.alt = payload.name || 'Foto Ekstrakurikuler';
                    imgWrapper.classList.remove('hidden');
                } else {
                    imgEl.src = '#';
                    imgWrapper.classList.add('hidden');
                }

                categoryEl.textContent = payload.category || 'Ekstrakurikuler';

                if (payload.sub_category) {
                    subCategoryEl.textContent = payload.sub_category;
                    subCategoryEl.classList.remove('hidden');
                    subCategoryEl.classList.add('inline-flex');
                } else {
                    subCategoryEl.textContent = '';
                    subCategoryEl.classList.add('hidden');
                    subCategoryEl.classList.remove('inline-flex');
                }

                const studentsCount = Number.isFinite(Number(payload.students_count)) ? Number(payload.students_count) : 0;
                membersEl.textContent = studentsCount + ' Siswa Aktif';

                titleEl.textContent = payload.name || '-';
                scheduleEl.textContent = payload.schedule || '-';
                instructorEl.textContent = payload.instructor_name || 'Belum ditentukan';
                descEl.textContent = payload.description || '-';

                if (catalogLinkEl && payload.catalog_url) {
                    catalogLinkEl.href = payload.catalog_url;
                }

                // Sinkronkan tombol pendaftaran / status dari kartu sumber (jika ada di halaman katalog)
                activeCardApplyButton = sourceCard ? sourceCard.querySelector('[data-open-apply-modal]') : null;
                const disabledStatusBtn = sourceCard ? sourceCard.querySelector('button[disabled]') : null;

                if (modalApplyBtn) {
                    if (activeCardApplyButton) {
                        modalApplyBtn.classList.remove('hidden');
                    } else {
                        modalApplyBtn.classList.add('hidden');
                    }
                }

                if (statusInfoEl) {
                    statusInfoEl.textContent = disabledStatusBtn ? disabledStatusBtn.textContent.trim() : '';
                }

                const achievements = Array.isArray(payload.achievements) ? payload.achievements : [];
                const totalAchievements = Number.isFinite(Number(payload.achievements_count))
                    ? Number(payload.achievements_count)
                    : achievements.length;

                achievementsBadgeEl.textContent = totalAchievements + ' Prestasi';
                achievementsListEl.innerHTML = '';

                if (achievements.length === 0) {
                    achievementsListEl.classList.add('hidden');
                    achievementsEmptyEl.classList.remove('hidden');
                } else {
                    achievementsEmptyEl.classList.add('hidden');
                    achievementsListEl.classList.remove('hidden');

                    achievements.forEach((item) => {
                        const row = document.createElement('div');
                        row.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded-xl bg-white border border-slate-200 shadow-2xs';

                        const left = document.createElement('div');
                        left.className = 'min-w-0';

                        const eventName = document.createElement('div');
                        eventName.className = 'text-xs sm:text-sm font-bold text-slate-900 truncate';
                        eventName.textContent = item.event_name || '-';

                        const meta = document.createElement('div');
                        meta.className = 'text-xs text-slate-500 mt-0.5';
                        meta.textContent = 'Tingkat ' + (item.level || '-') + (item.achieved_date ? ' · ' + item.achieved_date : '');

                        left.appendChild(eventName);
                        left.appendChild(meta);

                        const rankBadge = document.createElement('span');
                        rankBadge.className = 'self-start sm:self-auto shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200';
                        rankBadge.textContent = item.rank || '-';

                        row.appendChild(left);
                        row.appendChild(rankBadge);
                        achievementsListEl.appendChild(row);
                    });
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            if (modalApplyBtn) {
                modalApplyBtn.addEventListener('click', () => {
                    const targetApplyBtn = activeCardApplyButton;
                    closeModal();
                    if (targetApplyBtn) {
                        targetApplyBtn.click();
                    }
                });
            }

            document.querySelectorAll('[data-extracurricular-card]').forEach((card) => {
                const triggerOpen = () => {
                    try {
                        const payload = JSON.parse(card.getAttribute('data-extracurricular') || '{}');
                        openModalWithPayload(payload, card);
                    } catch (err) {
                        console.error('Gagal memuat detail ekstrakurikuler:', err);
                    }
                };

                card.addEventListener('click', (event) => {
                    const interactive = event.target.closest('a, button:not([disabled]), form, input, select, textarea');
                    if (interactive && !interactive.hasAttribute('data-open-extracurricular-detail')) {
                        return;
                    }
                    triggerOpen();
                });

                card.addEventListener('keydown', (event) => {
                    if (event.target !== card) {
                        return;
                    }
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        triggerOpen();
                    }
                });
            });

            modal.querySelectorAll('[data-close-extracurricular-modal]').forEach((el) => {
                el.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
    @endpush
@endonce
