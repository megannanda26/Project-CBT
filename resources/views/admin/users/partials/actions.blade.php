<div class="flex items-center justify-center space-x-2">
    {{-- Reset Password Button --}}
    <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST"
        onsubmit='return confirm(@js('Apakah Anda yakin ingin mereset password untuk '.$user->name.'?'."\n\n".'Password akan direset ke: '.($user->role === 'student' && $user->student ? 'NIS ('.$user->student->nis.')' : 'default (password123)').'?'))'
        class="inline">
        @csrf
        <button type="submit" title="Reset Password"
            class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/80 transition-colors">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
            Reset PW
        </button>
    </form>

    {{-- Delete Button --}}
    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
        onsubmit='return confirm(@js('Apakah Anda yakin ingin menghapus akun '.$user->name.'? Seluruh data terkait akan ikut terhapus.'))'
        class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" title="Hapus Akun"
            class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition-colors">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Hapus
        </button>
    </form>
</div>
