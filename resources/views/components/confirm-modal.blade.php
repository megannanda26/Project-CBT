{{-- Modal Alert & Konfirmasi Kustom Global --}}
<div id="custom-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="custom-confirm-title"
    aria-describedby="custom-confirm-message" aria-hidden="true"
    class="fixed inset-0 z-[110] hidden items-start justify-center p-4 opacity-0 transition-opacity duration-200 ease-out">

    {{-- Backdrop --}}
    <div data-confirm-backdrop class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    {{-- Panel --}}
    <div data-confirm-panel
        class="relative mt-24 w-full max-w-md scale-95 rounded-2xl border border-slate-200 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200 ease-out sm:mt-32">

        {{-- Icon Badge --}}
        <div data-confirm-icon-box
            class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600">
            {{-- Danger / Warning Icon --}}
            <svg data-confirm-icon="danger" class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <svg data-confirm-icon="warning" class="hidden h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
            <svg data-confirm-icon="info" class="hidden h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <h2 id="custom-confirm-title" class="mt-4 text-center text-lg font-bold text-slate-900">
            Konfirmasi Tindakan
        </h2>

        <p id="custom-confirm-message" class="mt-2 text-center text-sm leading-relaxed text-slate-600 whitespace-pre-line">
            Apakah Anda yakin ingin melanjutkan tindakan ini?
        </p>

        <div class="mt-6 flex items-center justify-center gap-3">
            <button type="button" data-confirm-cancel
                class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 cursor-pointer">
                Batal
            </button>
            <button type="button" data-confirm-accept
                class="inline-flex flex-1 items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-70 cursor-pointer">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
