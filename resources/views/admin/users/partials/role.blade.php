@if ($user->role === 'student')
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/60">
        Siswa
    </span>
@elseif ($user->role === 'instructor')
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
        Instruktur
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200/60">
        👑 {{ ucfirst($user->role) }}
    </span>
@endif
