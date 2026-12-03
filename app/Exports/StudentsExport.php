<?php

namespace App\Exports;

use App\Models\ExtracurricularStudent;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?int $extracurricularId;

    protected ?string $status;

    private int $rowNumber = 0;

    public function __construct(?int $extracurricularId = null, ?string $status = null)
    {
        $this->extracurricularId = $extracurricularId;
        $this->status = $status;
    }

    /**
     * Ambil data pendaftaran siswa yang terdaftar di ekskul.
     */
    public function collection(): \Illuminate\Support\Enumerable
    {
        $query = ExtracurricularStudent::query()
            ->with(['student.user', 'extracurricular']);

        if ($this->extracurricularId) {
            $query->where('extracurricular_id', $this->extracurricularId);
        }

        if ($this->status) {
            $query->where('registration_status', $this->status);
        }

        return $query->latest('registered_at')->get();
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
            'Jenis Kelamin',
            'Nomor HP / WA',
            'Ekstrakurikuler',
            'Status Pendaftaran',
            'Waktu Pendaftaran',
        ];
    }

    /**
     * Mapping baris data Excel.
     */
    public function map($registration): array
    {
        $this->rowNumber++;
        $student = $registration->student;

        return [
            $this->rowNumber,
            $student->nis ?? '-',
            $student->full_name ?? '-',
            $student->grade_class ?? '-',
            ($student?->gender ?? 'L') === 'L' ? 'Laki-laki' : 'Perempuan',
            $student->phone_number ?? '-',
            $registration->extracurricular->name ?? '-',
            ucfirst($registration->registration_status),
            $registration->registered_at ? $registration->registered_at->format('d/m/Y H:i') : '-',
        ];
    }
}
