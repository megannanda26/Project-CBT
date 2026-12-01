@php
    $attendanceCount = $activity->attendances_count ?? $activity->attendances->count();
    $statusCounts = [
        'hadir' => $activity->attendances->where('status', 'hadir')->count(),
        'izin' => $activity->attendances->where('status', 'izin')->count(),
        'sakit' => $activity->attendances->where('status', 'sakit')->count(),
        'alpa' => $activity->attendances->where('status', 'alpa')->count(),
    ];
@endphp
@if ($attendanceCount > 0)
    <div class="flex flex-wrap items-center justify-center gap-1">
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
            {{ $statusCounts['hadir'] }} Hadir
        </span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">
            {{ $statusCounts['izin'] }} Izin
        </span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
            {{ $statusCounts['sakit'] }} Sakit
        </span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">
            {{ $statusCounts['alpa'] }} Alpa
        </span>
    </div>
@else
    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
        Belum Diabsen
    </span>
@endif
