{{-- Modal Riwayat Prestasi Siswa Berprestasi --}}
<div id="top-student-modal" role="dialog" aria-modal="true" aria-labelledby="top-student-modal-name"
    aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4">

    {{-- Backdrop --}}
    <div data-close-top-student-modal class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    {{-- Panel --}}
    <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-7">
        <button type="button" data-close-top-student-modal
            class="absolute top-4 right-4 p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
            aria-label="Tutup profil prestasi siswa">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Header Profil Siswa --}}
        <div class="flex items-center gap-4 pb-5 border-b border-slate-100 pr-8">
            <div id="top-student-modal-avatar"
                class="w-16 h-16 rounded-2xl bg-blue-900 text-amber-400 flex items-center justify-center font-extrabold text-xl overflow-hidden border border-slate-200 shadow-sm shrink-0">
            </div>
            <div class="min-w-0">
                <span id="top-student-modal-count"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 mb-1">
                    🏅 0 Prestasi
                </span>
                <h2 id="top-student-modal-name" class="text-lg sm:text-xl font-extrabold text-slate-900 truncate"></h2>
                <p id="top-student-modal-meta" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
        </div>

        {{-- Daftar Seluruh Prestasi Siswa --}}
        <div class="mt-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                Daftar Kejuaraan yang Diraih
            </h3>
            <div id="top-student-modal-list" class="space-y-3"></div>
        </div>

        {{-- Footer Tutup --}}
        <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
            <button type="button" data-close-top-student-modal
                class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('top-student-modal');
            if (!modal) return;

            const avatarEl = document.getElementById('top-student-modal-avatar');
            const countEl = document.getElementById('top-student-modal-count');
            const nameEl = document.getElementById('top-student-modal-name');
            const metaEl = document.getElementById('top-student-modal-meta');
            const listEl = document.getElementById('top-student-modal-list');

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            const openModal = (payload) => {
                if (!payload) return;

                avatarEl.innerHTML = '';
                if (payload.photo_url) {
                    const img = document.createElement('img');
                    img.src = payload.photo_url;
                    img.alt = payload.full_name || 'Siswa';
                    img.className = 'w-full h-full object-cover';
                    avatarEl.appendChild(img);
                } else {
                    avatarEl.textContent = payload.initial || '?';
                }

                countEl.textContent = '🏅 ' + (payload.achievements_count || 0) + ' Prestasi Diraih';
                nameEl.textContent = payload.full_name || '-';
                metaEl.textContent = 'Kelas: ' + (payload.grade_class || '-') + ' · NIS: ' + (payload.nis || '-');

                listEl.innerHTML = '';
                const achievements = Array.isArray(payload.achievements) ? payload.achievements : [];

                achievements.forEach((item) => {
                    const row = document.createElement('div');
                    row.className = 'p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5';

                    const topLine = document.createElement('div');
                    topLine.className = 'flex flex-wrap items-center justify-between gap-2';

                    const rankBadge = document.createElement('span');
                    rankBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200';

                    const dateSpan = document.createElement('span');
                    dateSpan.className = 'text-[11px] font-medium text-slate-400';
                    dateSpan.textContent = item.achieved_date || '';

                    topLine.appendChild(rankBadge);
                    topLine.appendChild(dateSpan);

                    const eventTitle = document.createElement('div');
                    eventTitle.className = 'text-sm font-bold text-slate-900';
                    eventTitle.textContent = item.event_name || '-';

                    const subBadges = document.createElement('div');
                    subBadges.className = 'flex flex-wrap items-center gap-1.5 pt-0.5';

                    const ekskulBadge = document.createElement('span');
                    ekskulBadge.className = 'px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-900';
                    ekskulBadge.textContent = item.extracurricular_name || '-';

                    const levelBadge = document.createElement('span');
                    levelBadge.className = 'px-2 py-0.5 rounded-md text-[11px] font-medium bg-white text-slate-600 border border-slate-200';
                    levelBadge.textContent = 'Tingkat ' + (item.level || '-');

                    subBadges.appendChild(ekskulBadge);
                    subBadges.appendChild(levelBadge);

                    row.appendChild(topLine);
                    row.appendChild(eventTitle);
                    row.appendChild(subBadges);
                    listEl.appendChild(row);
                });

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            document.querySelectorAll('[data-top-student-card]').forEach((card) => {
                const triggerOpen = () => {
                    try {
                        const payload = JSON.parse(card.getAttribute('data-top-student') || '{}');
                        openModal(payload);
                    } catch (err) {
                        console.error('Gagal memuat data siswa berprestasi:', err);
                    }
                };

                card.addEventListener('click', triggerOpen);
                card.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        triggerOpen();
                    }
                });
            });

            modal.querySelectorAll('[data-close-top-student-modal]').forEach((el) => {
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
