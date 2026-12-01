<?php

namespace App\Exports;

use App\Models\Student;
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
     * Ambil data siswa yang terdaftar di ekskul.
     */
    public function collection(): \Illuminate\Support\Enumerable
    {
        $query = Student::whereNotNull('extracurricular_id')
            ->with(['extracurricular', 'user']);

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
    public function map($student): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $student->nis,
            $student->full_name,
            $student->grade_class,
            $student->gender === 'L' ? 'Laki-laki' : 'Perempuan',
            $student->phone_number ?? '-',
            $student->extracurricular->name ?? '-',
            ucfirst($student->registration_status),
            $student->registered_at ? $student->registered_at->format('d/m/Y H:i') : '-',
        ];
    }
}
