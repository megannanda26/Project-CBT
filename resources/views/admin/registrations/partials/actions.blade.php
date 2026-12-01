<div class="flex items-center justify-center space-x-2">
    @if ($student->registration_status !== 'accepted')
        <form action="{{ route('admin.registrations.approve', $student->id) }}" method="POST" class="inline">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition-colors">
                Setujui
            </button>
        </form>
    @endif

    @if ($student->registration_status !== 'rejected')
        <form action="{{ route('admin.registrations.reject', $student->id) }}" method="POST" class="inline">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition-colors">
                Tolak
            </button>
        </form>
    @endif
</div>
