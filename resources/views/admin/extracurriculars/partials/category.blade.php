@if ($extracurricular->category)
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-100 whitespace-nowrap">
        {{ $extracurricular->category }}
    </span>
@else
    <span class="text-xs text-slate-400 italic">-</span>
@endif
