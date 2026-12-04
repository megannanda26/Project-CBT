{{-- Modal Detail Prestasi Kejuaraan --}}
<div id="achievement-detail-modal" role="dialog" aria-modal="true" aria-labelledby="achievement-modal-title"
    aria-hidden="true"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4">

    {{-- Backdrop --}}
    <div data-close-achievement-modal class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    {{-- Panel --}}
    <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-2xl">
        {{-- Tombol Tutup Pojok Kanan Atas --}}
        <button type="button" data-close-achievement-modal
            class="absolute top-4 right-4 z-20 p-2 rounded-xl bg-white/90 hover:bg-white text-slate-500 hover:text-slate-800 border border-slate-200 shadow-sm transition-colors cursor-pointer"
            aria-label="Tutup detail prestasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Gambar Dokumentasi / Piagam (Jika Ada) --}}
        <div id="achievement-modal-image-wrapper" class="hidden w-full max-h-72 overflow-hidden bg-slate-100 border-b border-slate-200">
            <img id="achievement-modal-image" src="#" alt="Dokumentasi Prestasi"
                class="w-full max-h-72 object-cover">
        </div>

        <div class="p-6 sm:p-7 space-y-6">
            {{-- Header Info --}}
            <div>
                <div class="flex flex-wrap items-center gap-2 pr-10 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                         <span id="achievement-modal-rank" class="ml-1"></span>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        Tingkat <span id="achievement-modal-level" class="ml-1"></span>
                    </span>
                    <span id="achievement-modal-date" class="text-xs font-medium text-slate-400"></span>
                </div>

                <h2 id="achievement-modal-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug"></h2>

                <div class="mt-3 flex flex-row flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-600">
                    <div class="inline-flex items-center gap-1.5">
                        <span class="px-2.5 py-0.5 rounded-md font-semibold bg-indigo-50 text-indigo-700" id="achievement-modal-ekskul"></span>
                    </div>
                    <div class="inline-flex items-center gap-1.5">
                        <span>Pembina: <strong class="text-slate-800" id="achievement-modal-instructor"></strong></span>
                    </div>
                </div>
            </div>

            {{-- Deskripsi Lengkap --}}
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                    Deskripsi 
                </h3>
                <p id="achievement-modal-description" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></p>
            </div>

            {{-- Daftar Siswa yang Terlibat --}}
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-sm font-bold text-slate-900">
                        Siswa yang Terlibat
                    </h3>
                    <span id="achievement-modal-students-badge"
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-900 border border-blue-200">
                        0 Siswa
                    </span>
                </div>

                <div id="achievement-modal-students-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>

                <div id="achievement-modal-students-empty"
                    class="hidden py-5 px-4 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                    Data perwakilan siswa belum dicantumkan pada prestasi ini.
                </div>
            </div>

            {{-- Footer Tutup --}}
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="button" data-close-achievement-modal
                    class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('achievement-detail-modal');
            if (!modal) return;

            const imgWrapper = document.getElementById('achievement-modal-image-wrapper');
            const imgEl = document.getElementById('achievement-modal-image');
            const rankEl = document.getElementById('achievement-modal-rank');
            const levelEl = document.getElementById('achievement-modal-level');
            const dateEl = document.getElementById('achievement-modal-date');
            const titleEl = document.getElementById('achievement-modal-title');
            const ekskulEl = document.getElementById('achievement-modal-ekskul');
            const instructorEl = document.getElementById('achievement-modal-instructor');
            const descEl = document.getElementById('achievement-modal-description');
            const studentsBadgeEl = document.getElementById('achievement-modal-students-badge');
            const studentsGridEl = document.getElementById('achievement-modal-students-grid');
            const studentsEmptyEl = document.getElementById('achievement-modal-students-empty');

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            };

            const openModalWithPayload = (payload) => {
                if (!payload) return;

                if (payload.image_url) {
                    imgEl.src = payload.image_url;
                    imgEl.alt = payload.event_name || 'Dokumentasi Prestasi';
                    imgWrapper.classList.remove('hidden');
                } else {
                    imgEl.src = '#';
                    imgWrapper.classList.add('hidden');
                }

                rankEl.textContent = payload.rank || '-';
                levelEl.textContent = payload.level || '-';
                dateEl.textContent = payload.achieved_date || '';
                titleEl.textContent = payload.event_name || '-';
                ekskulEl.textContent = payload.extracurricular_name || '-';
                instructorEl.textContent = payload.instructor_name || 'Belum ditentukan';
                descEl.textContent = payload.description || '-';

                const students = Array.isArray(payload.students) ? payload.students : [];
                studentsBadgeEl.textContent = students.length + ' Siswa';
                studentsGridEl.innerHTML = '';

                if (students.length === 0) {
                    studentsGridEl.classList.add('hidden');
                    studentsEmptyEl.classList.remove('hidden');
                } else {
                    studentsEmptyEl.classList.add('hidden');
                    studentsGridEl.classList.remove('hidden');

                    students.forEach((student) => {
                        const card = document.createElement('div');
                        card.className = 'flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200 shadow-2xs';

                        const avatar = document.createElement('div');
                        avatar.className = 'w-10 h-10 rounded-xl bg-blue-900 text-amber-400 flex items-center justify-center font-bold text-sm overflow-hidden border border-slate-200 shrink-0';

                        if (student.photo_url) {
                            const photo = document.createElement('img');
                            photo.src = student.photo_url;
                            photo.alt = student.full_name || 'Siswa';
                            photo.className = 'w-full h-full object-cover';
                            avatar.appendChild(photo);
                        } else {
                            avatar.textContent = student.initial || '?';
                        }

                        const info = document.createElement('div');
                        info.className = 'min-w-0 flex-1';

                        const name = document.createElement('div');
                        name.className = 'text-sm font-bold text-slate-900 truncate';
                        name.textContent = student.full_name || '-';

                        const meta = document.createElement('div');
                        meta.className = 'text-xs text-slate-500 truncate';
                        meta.textContent = 'NIS: ' + (student.nis || '-') + ' · ' + (student.grade_class || '-');

                        info.appendChild(name);
                        info.appendChild(meta);

                        card.appendChild(avatar);
                        card.appendChild(info);
                        studentsGridEl.appendChild(card);
                    });
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            };

            document.querySelectorAll('[data-achievement-card]').forEach((card) => {
                const triggerOpen = () => {
                    try {
                        const payload = JSON.parse(card.getAttribute('data-achievement') || '{}');
                        openModalWithPayload(payload);
                    } catch (err) {
                        console.error('Gagal memuat detail prestasi:', err);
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

            modal.querySelectorAll('[data-close-achievement-modal]').forEach((el) => {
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
