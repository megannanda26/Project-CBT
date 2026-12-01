<div class="font-bold text-slate-900">{{ $user->name }}</div>
@if ($user->student)
    <div class="text-xs text-slate-500 font-mono mt-0.5">NIS: {{ $user->student->nis }}</div>
@endif
