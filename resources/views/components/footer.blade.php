<footer class="bg-slate-900 text-slate-300 mt-auto border-t-4  z-40 ">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
            {{-- Identitas Sekolah --}}
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-11 h-11 rounded-full overflow-hidden shadow-md group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/smkwikrama.png') }}" alt="Logo SMK Wikrama" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-extrabold text-white text-base tracking-wide">SMK WIKRAMA BOGOR</h3>
                        <p class="text-xs text-amber-400 font-medium">Sistem Informasi Manajemen Ekstrakurikuler</p>
                    </div>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                    Mewadahi pengembangan minat, bakat, kebugaran fisik, serta kepemimpinan siswa melalui pembinaan ekstrakurikuler yang terstruktur, disiplin, dan berorientasi prestasi.
                </p>
                <div class="text-xs text-slate-400 space-y-1 pt-2">
                    <p>📍 Jl. Raya Wangun, Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16146</p>
                    <p>📞 (0251) 8242411 | ✉️ prohumasi@smkwikrama.sch.id</p>
                </div>
            </div>

            {{-- Tautan Navigasi --}}
            <div>
                <h4 class="text-sm font-bold text-white tracking-wider uppercase mb-4 border-l-2 border-amber-500 pl-2">
                    Tautan Utama
                </h4>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Beranda Sekolah</a></li>
                    <li><a href="{{ route('achievements.index') }}" class="hover:text-amber-400 transition-colors">Galeri Prestasi Siswa</a></li>
                    <li><a href="{{ route('student.extracurriculars.index') }}" class="hover:text-amber-400 transition-colors">Katalog Ekstrakurikuler</a></li>
                    @auth
                        @if(auth()->user()->isStudent())
                            <li><a href="{{ route('student.attendances.index') }}" class="hover:text-amber-400 transition-colors">Presensi Saya</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition-colors">Portal Masuk Siswa / Guru</a></li>
                    @endauth
                </ul>
            </div>

            {{-- Budaya & Pembiasaan --}}
            <div>
                <h4 class="text-sm font-bold text-white tracking-wider uppercase mb-4 border-l-2 border-amber-500 pl-2">
                    Budaya Wikrama
                </h4>
                <ul class="space-y-1.5 text-xs text-slate-400">
                    <li class="flex items-center space-x-2">
                        <span class="text-amber-400 font-bold">✓</span>
                        <span>Disiplin & Tepat Waktu</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-amber-400 font-bold">✓</span>
                        <span>Akhlakul Karimah</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-amber-400 font-bold">✓</span>
                        <span>Kerjasama & Sportivitas</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-amber-400 font-bold">✓</span>
                        <span>Peduli Lingkungan & Bersih</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 space-y-3 sm:space-y-0">
            <p>&copy; {{ date('Y') }} SMK Wikrama Bogor. Hak Cipta Dilindungi.</p>
            <p class="text-[11px] text-slate-500">
                Motto: <span class="italic text-slate-400">"Ilmu yang Amaliah, Amal yang Ilmiah, Akhlakul Karimah"</span>
            </p>
        </div>
    </div>
</footer>
