@if ($student->registration_status === 'accepted')
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
        ✓ Diterima
    </span>
@elseif ($student->registration_status === 'rejected')
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
        ✕ Ditolak
    </span>
@elseif ($student->registration_status === 'exit_request')
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
        🚪 Mengajukan Keluar
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
        ⏳ Menunggu
    </span>
@endif
