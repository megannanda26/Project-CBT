@if ($extracurricular->instructor)
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
        {{ $extracurricular->instructor->name }}
    </span>
@else
    <span class="text-xs text-slate-400 italic">Belum ditentukan</span>
@endif
