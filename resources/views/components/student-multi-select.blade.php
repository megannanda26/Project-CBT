@props([
    'students' => collect(),
    'selectedIds' => [],
])

@php
    $selectedSet = collect($selectedIds)->map(fn ($id) => (int) $id)->unique()->values()->all();
@endphp

<div data-student-multiselect class="space-y-3">
    <div class="flex items-center justify-between gap-2">
        <label class="block text-sm font-semibold text-slate-700">
            Siswa yang Terlibat
            <span class="text-xs font-normal text-slate-400">(Opsional · Pilih satu atau lebih siswa)</span>
        </label>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
            <span data-selected-count>{{ count($selectedSet) }}</span>&nbsp;dipilih
        </span>
    </div>

    {{-- Selected Student Chips --}}
    <div data-selected-chips class="flex flex-wrap gap-1.5 {{ count($selectedSet) === 0 ? 'hidden' : '' }}"></div>

    {{-- Search Box --}}
    <div class="relative">
        <input type="text" data-student-search
            placeholder="Cari nama lengkap, NIS, atau kelas siswa..."
            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
        </svg>
    </div>

    {{-- Scrollable Checklist --}}
    <div class="max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 divide-y divide-slate-100">
        @forelse ($students as $student)
            @php
                $isChecked = in_array((int) $student->id, $selectedSet, true);
                $gradeText = $student->grade_class && $student->grade_class !== '-' ? $student->grade_class : 'Kelas -';
            @endphp
            <label data-student-item
                data-search="{{ strtolower($student->full_name . ' ' . $student->nis . ' ' . $student->grade_class) }}"
                data-label="{{ $student->full_name }} ({{ $gradeText }})"
                class="flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-white transition-colors cursor-pointer">
                <div class="flex items-center gap-3 min-w-0">
                    <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                        @checked($isChecked)
                        class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-800 truncate">{{ $student->full_name }}</div>
                        <div class="text-xs text-slate-500">NIS: {{ $student->nis }}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-white text-slate-600 border border-slate-200 shrink-0">
                    {{ $gradeText }}
                </span>
            </label>
        @empty
            <div class="p-4 text-center text-xs text-slate-400">
                Belum ada data siswa di sistem.
            </div>
        @endforelse

        @if ($students->isNotEmpty())
            <div data-student-empty class="hidden p-4 text-center text-xs text-slate-400">
                Tidak ditemukan siswa yang cocok dengan pencarian.
            </div>
        @endif
    </div>

    @error('student_ids')
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
    @error('student_ids.*')
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>

@once
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-student-multiselect]').forEach((container) => {
                const searchInput = container.querySelector('[data-student-search]');
                const items = container.querySelectorAll('[data-student-item]');
                const emptyState = container.querySelector('[data-student-empty]');
                const countEl = container.querySelector('[data-selected-count]');
                const chipsBox = container.querySelector('[data-selected-chips]');

                const renderChipsAndCount = () => {
                    const checkedInputs = Array.from(container.querySelectorAll('input[name="student_ids[]"]:checked'));

                    if (countEl) {
                        countEl.textContent = checkedInputs.length;
                    }

                    if (!chipsBox) return;

                    chipsBox.innerHTML = '';
                    chipsBox.classList.toggle('hidden', checkedInputs.length === 0);

                    checkedInputs.forEach((checkbox) => {
                        const row = checkbox.closest('[data-student-item]');
                        const labelText = row?.dataset.label || 'Siswa';

                        const chip = document.createElement('span');
                        chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200';

                        const textSpan = document.createElement('span');
                        textSpan.textContent = labelText;

                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'text-indigo-500 hover:text-rose-600 font-bold leading-none cursor-pointer';
                        removeBtn.setAttribute('aria-label', 'Hapus pilihan ' + labelText);
                        removeBtn.textContent = '×';
                        removeBtn.addEventListener('click', () => {
                            checkbox.checked = false;
                            renderChipsAndCount();
                        });

                        chip.appendChild(textSpan);
                        chip.appendChild(removeBtn);
                        chipsBox.appendChild(chip);
                    });
                };

                if (searchInput) {
                    searchInput.addEventListener('input', () => {
                        const q = searchInput.value.trim().toLowerCase();
                        let visible = 0;

                        items.forEach((item) => {
                            const match = !q || (item.dataset.search || '').includes(q);
                            item.classList.toggle('hidden', !match);
                            if (match) visible++;
                        });

                        if (emptyState) {
                            emptyState.classList.toggle('hidden', visible > 0);
                        }
                    });
                }

                container.querySelectorAll('input[name="student_ids[]"]').forEach((checkbox) => {
                    checkbox.addEventListener('change', renderChipsAndCount);
                });

                renderChipsAndCount();
            });
        });
    </script>
    @endpush
@endonce
