<?php

namespace App\Exports;

use App\Models\Activity;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendancesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Activity $activity;
    private int $rowNumber = 0;

    public function __construct(Activity $activity)
    {
        $this->activity = $activity;
    }

    /**
     * Ambil seluruh siswa aktif pada ekskul ini beserta status absensinya di kegiatan ini.
     */
    public function collection(): \Illuminate\Support\Enumerable
    {
        return Student::whereHas('extracurriculars', function ($query): void {
            $query->where('extracurriculars.id', $this->activity->extracurricular_id)
                ->where('extracurricular_student.registration_status', 'accepted');
        })
            ->orderBy('full_name')
            ->get();
    }

    /**
     * Header kolom di file Excel.
     */
    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Lengkap',
            'Kelas',
            'Status Kehadiran',
            'Catatan / Keterangan',
            'Ekstrakurikuler',
            'Judul Kegiatan',
            'Tanggal Pertemuan',
        ];
    }

    /**
     * Mapping baris data Excel.
     */
    public function map($student): array
    {
        $this->rowNumber++;

        $attendance = $this->activity->attendances->firstWhere('student_id', $student->id);
        $status = $attendance ? ucfirst($attendance->status) : 'Belum Diabsen';
        $notes = $attendance ? ($attendance->notes ?? '-') : '-';

        return [
            $this->rowNumber,
            $student->nis,
            $student->full_name,
            $student->grade_class,
            $status,
            $notes,
            $this->activity->extracurricular->name ?? '-',
            $this->activity->title,
            $this->activity->activity_date ? $this->activity->activity_date->format('d/m/Y') : '-',
        ];
    }
}
