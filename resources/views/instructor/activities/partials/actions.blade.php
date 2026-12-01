<div class="flex items-center justify-center space-x-2">
    <a href="{{ route('instructor.attendances.show', $activity->id) }}"
        class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white transition-colors shadow-sm">
        Presensi
    </a>
    <a href="{{ route('instructor.activities.edit', $activity->id) }}"
        class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 transition-colors">
        Edit
    </a>
    <form action="{{ route('instructor.activities.destroy', $activity->id) }}" method="POST"
        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertemuan ini?');"
        class="inline">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 transition-colors">
            Hapus
        </button>
    </form>
</div>
