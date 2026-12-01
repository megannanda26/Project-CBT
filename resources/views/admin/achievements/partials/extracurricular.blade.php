@if ($achievement->extracurricular)
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
        {{ $achievement->extracurricular->name }}
    </span>
@else
    <span class="text-xs text-slate-400 italic">-</span>
@endif
