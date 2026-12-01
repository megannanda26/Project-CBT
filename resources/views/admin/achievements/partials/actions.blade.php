<div class="flex items-center justify-center space-x-2">
    <a href="{{ route('admin.achievements.edit', $achievement->id) }}"
        class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 transition-colors">
        Edit
    </a>
    <form action="{{ route('admin.achievements.destroy', $achievement->id) }}" method="POST"
        onsubmit='return confirm(@js('Apakah Anda yakin ingin menghapus data prestasi '.$achievement->event_name.'?'))'
        class="inline">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="px-2.5 py-1.5 text-xs font-medium rounded-lg text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 transition-colors">
            Hapus
        </button>
    </form>
</div>
