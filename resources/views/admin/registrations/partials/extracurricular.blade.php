<span class="font-semibold text-indigo-700">
    {{ $student->extracurricular->name ?? '-' }}
</span>
<div class="text-xs text-slate-500">{{ $student->extracurricular->schedule ?? '' }}</div>
