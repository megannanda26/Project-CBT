{{-- Modal Konfirmasi Logout --}}
<div id="logout-modal" role="dialog" aria-modal="true" aria-labelledby="logout-modal-title"
    aria-describedby="logout-modal-description" aria-hidden="true"
    class="fixed inset-0 z-[100] hidden items-start justify-center opacity-0 transition-opacity duration-200 ease-out">

    {{-- Backdrop --}}
    <div data-logout-backdrop class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    {{-- Panel --}}
    <div data-logout-panel
        class="relative mt-24 w-[calc(100%-2rem)] max-w-sm scale-95 rounded-2xl border border-slate-200 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200 ease-out sm:mt-32">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </div>

        <h2 id="logout-modal-title" class="mt-4 text-center text-lg font-bold text-slate-900">
            Keluar dari akun?
        </h2>
        <p id="logout-modal-description" class="mt-2 text-center text-sm leading-relaxed text-slate-500">
            Sesi Anda akan diakhiri. Anda perlu masuk kembali untuk mengakses portal ekstrakurikuler.
        </p>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" data-logout-cancel
                class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2">
                Batal
            </button>
            <button type="button" data-logout-confirm
                class="inline-flex w-full items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>
