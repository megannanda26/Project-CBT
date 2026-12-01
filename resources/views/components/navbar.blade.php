    {{-- Main Navbar --}}
    @php
        $dashboardRoute = null;
        $dashboardLabel = 'Panel Saya';
        $roleName = 'Pengguna';

        if (auth()->check()) {
            if (auth()->user()->isAdmin()) {
                $dashboardRoute = route('admin.dashboard');
                $dashboardLabel = 'Panel Admin';
                $roleName = 'Administrator';
            } elseif (auth()->user()->isInstructor()) {
                $dashboardRoute = route('instructor.dashboard');
                $dashboardLabel = 'Panel Pembina';
                $roleName = 'Pembina Ekskul';
            } elseif (auth()->user()->isStudent()) {
                $dashboardRoute = route('student.dashboard');
                $dashboardLabel = 'Panel Siswa';
                $roleName = 'Siswa';
            }
        }

        $isGeneralPage = request()->routeIs('home') || request()->routeIs('achievements.*') || request()->routeIs('student.extracurriculars.index');
    @endphp

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                {{-- Logo, Brand Sekolah & Tombol Toggle Sidebar Mobile --}}
                <div class="flex items-center space-x-3 sm:space-x-8">
                    {{-- Tombol Toggle Sidebar Mobile (tersedia untuk semua user yang login) --}}
                    @auth
                        <button id="sidebar-toggle-btn" type="button"
                            class="lg:hidden p-2 -ml-2 rounded-xl text-slate-600 hover:text-blue-900 hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-900"
                            aria-label="Buka navigasi sidebar">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    @endauth

                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center text-amber-400 shadow-md group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/smkwikrama2.png') }}" alt="Logo SMK Wikrama" class="w-10 h-10">
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-base sm:text-lg tracking-tight leading-none">
                                SMK WIKRAMA
                            </div>
                            <div class="text-[11px] font-semibold text-amber-600 tracking-wider uppercase mt-1">
                                Sistem Ekstrakurikuler
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Navigation Links: HANYA HALAMAN GENERAL / UMUM --}}
                    <div class="hidden lg:flex items-center justify-center space-x-1">
                        <a href="{{ route('home') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:text-blue-900 hover:bg-slate-50' }}">
                            Beranda
                        </a>
                        <a href="{{ route('achievements.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('achievements.index') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:text-blue-900 hover:bg-slate-50' }}">
                            Prestasi
                        </a>
                        <a href="{{ route('student.extracurriculars.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('student.extracurriculars.index') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:text-blue-900 hover:bg-slate-50' }}">
                            Ekstrakurikuler
                        </a>
                    </div>

                {{-- Right Section: Auth / Profile / Quick Actions --}}
                <div class="flex items-center space-x-2 sm:space-x-3">
                    @auth
                        {{-- Tombol Cepat ke Dashboard Sesuai Role (jika sedang di halaman umum) --}}

                        {{-- User Profile Snippet --}}
                        <div class="flex items-center space-x-2 sm:space-x-2.5">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-blue-900 font-bold text-sm shadow-2xs overflow-hidden">
                                @if (auth()->user()->profile_photo)
                                    <img src="{{ Storage::url(auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="hidden sm:block">
                                <div class="text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] font-semibold text-slate-500 uppercase">{{ $roleName }}</div>
                            </div>
                        </div>

                        {{-- Tombol Logout --}}
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" data-logout-trigger
                                class="text-xs font-semibold text-rose-700 hover:text-rose-800 px-3 py-2 rounded-xl border border-rose-200 hover:bg-rose-50 transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 text-xs font-bold text-white bg-blue-900 hover:bg-blue-800 rounded-xl shadow-xs hover:shadow transition-all space-x-2">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Portal Masuk</span>
                        </a>

                        {{-- Tombol Toggle Menu Navigasi Umum Mobile untuk Tamu/Guest --}}
                        <button id="general-menu-toggle-btn" type="button"
                            class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-blue-900 hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-900"
                            aria-label="Buka menu navigasi umum">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Dropdown Navigasi Umum Khusus Layar Mobile untuk Tamu (Guest) --}}
        @guest
            <div id="general-mobile-menu" class="hidden lg:hidden border-t border-slate-200 px-4 pt-3 pb-4 space-y-1 bg-white shadow-lg">
                <a href="{{ route('home') }}"
                    class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ route('achievements.index') }}"
                    class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('achievements.index') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Prestasi
                </a>
                <a href="{{ route('student.extracurriculars.index') }}"
                    class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('student.extracurriculars.index') ? 'text-blue-900 bg-blue-50/80 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Ekstrakurikuler
                </a>
            </div>
        @endguest
    </nav>
