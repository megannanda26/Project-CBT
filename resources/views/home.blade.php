@extends('layouts.app')

@section('content')
{{-- HERO SECTION --}}
<div class="relative bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white overflow-hidden py-16 sm:py-24">
    {{-- Decorative Glow Circles --}}
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-blue-900/60 border border-blue-700/50 text-amber-400 text-xs font-bold tracking-wide uppercase mb-6 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                <span>Portal Kesiswaan • SMK Wikrama Bogor</span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight sm:leading-none">
                Wadah Bakat, <br class="hidden sm:inline" />
                Karakter, & <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500">Prestasi Juara</span>
            </h1>

            <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                Sistem Informasi Manajemen Ekstrakurikuler SMK Wikrama Bogor. Memfasilitasi pendaftaran mandiri siswa, pemantauan kehadiran presensi digital, dan rekam jejak prestasi kejuaraan sekolah.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('student.extracurriculars.index') }}"
                    class="px-6 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-bold rounded-xl shadow-lg shadow-amber-500/20 transition-all flex items-center space-x-2">
                    <span>{{ auth()->check() && auth()->user()->isStudent() ? 'Pilih & Daftar Ekskul' : 'Lihat Katalog Ekskul' }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
                <a href="{{ route('achievements.index') }}"
                    class="px-6 py-3.5 bg-white/10 hover:bg-white/15 text-white font-semibold rounded-xl border border-white/20 backdrop-blur-sm transition-all flex items-center space-x-2">
                    <span>🏆 Galeri Prestasi Siswa</span>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- STATISTIK CAPAIAN SEKOLAH --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xl">
        <div class="text-center p-3 border-r border-slate-100 last:border-0">
            <div class="text-2xl sm:text-4xl font-extrabold text-blue-950">{{ $totalEkskul }}</div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Cabang Ekskul</div>
        </div>
        <div class="text-center p-3 border-r border-slate-100 last:border-0">
            <div class="text-2xl sm:text-4xl font-extrabold text-blue-950">{{ $totalStudents }}</div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Siswa Aktif</div>
        </div>
        <div class="text-center p-3 border-r border-slate-100 last:border-0">
            <div class="text-2xl sm:text-4xl font-extrabold text-amber-600">{{ $totalAchievements }}</div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Prestasi Diraih</div>
        </div>
        <div class="text-center p-3">
            <div class="text-2xl sm:text-4xl font-extrabold text-emerald-600">100%</div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Presensi Digital</div>
        </div>
    </div>
</div>

{{-- PILIHAN EKSTRAKURIKULER UNGGULAN (4 PILAR KATEGORI) --}}
@php
    $categoryTabs = [
        \App\Models\Extracurricular::CATEGORY_EXTRACURRICULAR => [
            'label' => 'Ekstrakurikuler',
            'rule' => 'Wajib 1 pilihan untuk seluruh siswa (+ Pramuka wajib otomatis bagi Kelas X).',
        ],
        \App\Models\Extracurricular::CATEGORY_PRODUKTIF => [
            'label' => 'Produktif',
            'rule' => 'Wajib 1 pilihan pengembangan keahlian jurusan khusus untuk siswa Kelas XI.',
        ],
        \App\Models\Extracurricular::CATEGORY_SENI_BUDAYA => [
            'label' => 'Seni Budaya',
            'rule' => 'Wajib 1 pilihan apresiasi seni tradisi maupun modern untuk seluruh siswa.',
        ],
        \App\Models\Extracurricular::CATEGORY_KEPUTRIAN => [
            'label' => 'Keputrian',
            'rule' => 'Wajib 1 pilihan pembinaan karakter & keterampilan khusus siswi perempuan.',
        ],
    ];
    $defaultCategory = array_key_first($categoryTabs);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 mb-8">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-amber-600">4 Pilar Pengembangan Diri</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                Program & Ekstrakurikuler Unggulan
            </h2>
        </div>

        {{-- Interactive Category Pill Tabs --}}
        <div role="tablist" aria-label="Kategori Ekstrakurikuler"
            class="inline-flex flex-wrap gap-1.5 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80">
            @foreach ($categoryTabs as $categoryKey => $meta)
                @php $isActiveTab = $categoryKey === $defaultCategory; @endphp
                <button type="button"
                    role="tab"
                    data-home-category-tab="{{ $categoryKey }}"
                    aria-selected="{{ $isActiveTab ? 'true' : 'false' }}"
                    class="home-category-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer {{ $isActiveTab ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80' }}">
                    <span>{{ $meta['label'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Tab Panels per Category --}}
    @foreach ($categoryTabs as $categoryKey => $meta)
        @php
            $items = $extracurricularsByCategory->get($categoryKey, collect());
            $isActivePanel = $categoryKey === $defaultCategory;
        @endphp
        <div role="tabpanel"
            data-home-category-panel="{{ $categoryKey }}"
            class="{{ $isActivePanel ? '' : 'hidden' }}">

            {{-- Info Ketentuan Kategori & Link Filter Katalog --}}
            <div class="mb-6 px-4 py-3 rounded-xl bg-blue-50/70 border border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-xs sm:text-sm text-blue-950">
                    <span><strong>Ketentuan {{ $meta['label'] }}:</strong> {{ $meta['rule'] }}</span>
                </div>
                <a href="{{ route('student.extracurriculars.index', ['category' => $categoryKey]) }}"
                    class="text-xs font-bold text-blue-900 hover:text-blue-700 inline-flex items-center gap-1 whitespace-nowrap">
                    <span>Lihat Semua {{ $meta['label'] }}</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($items as $ekskul)
                    <div class="relative bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group overflow-hidden">
                        {{-- Background Image dengan gradasi fade halus ke bawah --}}
                        @if ($ekskul->image)
                            <div class="absolute inset-x-0 top-0 h-44 pointer-events-none overflow-hidden z-0">
                                <img src="{{ Storage::url($ekskul->image) }}"
                                    alt="{{ $ekskul->name }}"
                                    class="w-full h-full object-cover object-center opacity-95 group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-b from-white/5 via-white/15 to-white"></div>
                            </div>
                        @endif

                        {{-- Konten Utama Card --}}
                        <div class="relative z-10 flex flex-col justify-between h-full">
                            <div>
                                <div class="flex items-center justify-between gap-2 {{ $ekskul->image ? 'mb-20' : '' }}">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50/95 text-blue-900 border border-blue-200 backdrop-blur-xs">
                                        {{ $ekskul->category }}
                                    </span>
                                    @if ($ekskul->sub_category)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100/95 text-slate-700 border border-slate-200 backdrop-blur-xs">
                                            {{ $ekskul->sub_category }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-2xl font-bold text-slate-900 mt-4 group-hover:text-blue-900 transition-colors">
                                    {{ $ekskul->name }}
                                </h3>

                                <p class="text-xs sm:text-sm text-slate-500 mt-2 line-clamp-3 leading-relaxed">
                                    {{ $ekskul->description ?? 'Kegiatan pengembangan bakat, keterampilan, dan karakter siswa SMK Wikrama Bogor.' }}
                                </p>

                                <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-xs sm:text-sm text-slate-600">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-blue-900">🗓️</span>
                                        <span><strong class="text-slate-700">Jadwal:</strong> {{ $ekskul->schedule }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-blue-900">👤</span>
                                        <span><strong class="text-slate-700">Pembina:</strong> {{ $ekskul->instructor->name ?? 'Belum ditentukan' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100">
                                <a href="{{ route('student.extracurriculars.index', ['category' => $ekskul->category]) }}"
                                    class="w-full inline-flex justify-center items-center py-3.5 px-4 text-xs sm:text-sm font-bold rounded-full bg-blue-900 hover:bg-blue-800 text-white shadow-sm transition-colors">
                                    {{ auth()->check() && auth()->user()->isStudent() ? 'Daftar Sekarang' : 'Lihat Selengkapnya' }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 text-slate-400">
                        Belum ada data ekstrakurikuler pada kategori {{ $meta['label'] }}.
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>

{{-- HIGHLIGHT PRESTASI SEKOLAH --}}
<div class="bg-slate-100/70 border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-amber-600">Hall of Fame</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                Prestasi Kejuaraan Terkini
            </h2>
            <p class="text-sm text-slate-600 mt-2">
                Apresiasi setinggi-tingginya kepada para siswa yang telah mengharumkan nama SMK Wikrama di berbagai ajang kejuaraan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($achievements as $prestasi)
                <div class="relative bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden">
                    {{-- Background Image dengan gradasi fade halus di bagian atas --}}
                    @if ($prestasi->image)
                        <div class="absolute inset-x-0 top-0 h-44 pointer-events-none overflow-hidden z-0">
                            <img src="{{ Storage::url($prestasi->image) }}" alt="{{ $prestasi->event_name }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/70 to-white"></div>
                        </div>
                    @endif

                    {{-- Konten Utama Card --}}
                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex justify-between items-start gap-2 mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50/95 text-amber-800 border border-amber-200 shadow-sm backdrop-blur-sm">
                                    🏆 {{ $prestasi->rank }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $prestasi->achieved_date ? $prestasi->achieved_date->format('d M Y') : '' }}
                                </span>
                            </div>

                            <h3 class="font-bold text-slate-900 text-base line-clamp-2">
                                {{ $prestasi->event_name }}
                            </h3>

                            <div class="flex items-center space-x-2 mt-3">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-blue-900">
                                    {{ $prestasi->extracurricular->name ?? '-' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                    Tingkat {{ $prestasi->level }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-500 mt-3 line-clamp-2">
                                {{ $prestasi->description ?? 'Prestasi membanggakan dari perwakilan siswa SMK Wikrama.' }}
                            </p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-slate-100 text-[11px] text-amber-600 font-semibold">
                            ★ Raihan Resmi Sekolah
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-400">
                    Belum ada prestasi yang ditambahkan.
                </div>
            @endforelse
            
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('achievements.index') }}"
                class="inline-flex items-center px-6 py-3 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm transition-colors space-x-2">
                <span>Lihat Seluruh Galeri Prestasi</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</div>

{{-- NILAI KARAKTER & PEMBIASAAN BAIK WIKRAMA --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-extrabold uppercase tracking-widest text-blue-900">Karakter & Pembiasaan</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
            Mengapa Ekstrakurikuler di Wikrama?
        </h2>
        <p class="text-sm text-slate-600 mt-2">
            Pendidikan bukan hanya tentang akademik di dalam kelas, tetapi juga pembentukan watak, kepemimpinan, dan kesehatan raga.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center text-2xl mb-4">
                ⏱️
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Disiplin Kehadiran</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Absensi digital terpusat melatih siswa untuk selalu hadir tepat waktu dan bertanggung jawab atas pilihannya.
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-2xl mb-4">
                🤝
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Kerjasama Tim</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Melatih empati, komunikasi positif, dan solidaritas antar teman seangkatan maupun lintas tingkatan kelas.
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl mb-4">
                💪
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Kebugaran Fisik</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Menjaga stamina dan daya tahan tubuh agar selalu prima dalam menghadapi aktivitas belajar sehari-hari.
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center text-2xl mb-4">
                🎯
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Jiwa Kompetitif Sehat</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Mempersiapkan siswa untuk berkompetisi secara sportif di tingkat kota, provinsi, hingga tingkat nasional.
            </p>
        </div>
    </div>
</div>

{{-- CTA SECTION --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="bg-gradient-to-r from-blue-950 via-slate-900 to-blue-900 rounded-3xl p-8 sm:p-12 text-white text-center relative overflow-hidden shadow-xl border border-blue-800">
        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
            Siap Mengembangkan Bakatmu di Wikrama?
        </h2>
        <p class="mt-3 text-sm sm:text-base text-slate-300 max-w-xl mx-auto">
            Masuk ke portal siswa dan tentukan kegiatan ekstrakurikuler yang ingin kamu tekuni semester ini!
        </p>
        <div class="mt-8">
            <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('student.extracurriculars.index') : route('login') }}"
                class="inline-flex items-center px-8 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-bold rounded-xl shadow-lg shadow-amber-500/20 transition-all">
                Mulai Pendaftaran Sekarang &rarr;
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('[data-home-category-tab]');
        const panels = document.querySelectorAll('[data-home-category-panel]');

        const activeClasses = ['bg-blue-900', 'text-white', 'shadow-sm'];
        const inactiveClasses = ['text-slate-600', 'hover:text-slate-900', 'hover:bg-white/80'];

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const selectedCategory = tab.getAttribute('data-home-category-tab');

                tabs.forEach((btn) => {
                    const isSelected = btn.getAttribute('data-home-category-tab') === selectedCategory;
                    btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');

                    if (isSelected) {
                        btn.classList.remove(...inactiveClasses);
                        btn.classList.add(...activeClasses);
                    } else {
                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);
                    }
                });

                panels.forEach((panel) => {
                    const isMatch = panel.getAttribute('data-home-category-panel') === selectedCategory;
                    panel.classList.toggle('hidden', !isMatch);
                });
            });
        });
    });
</script>
@endpush
