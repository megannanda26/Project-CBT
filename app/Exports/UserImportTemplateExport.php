<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserImportTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    protected string $type;

    public function __construct(string $type = 'student')
    {
        $this->type = $type;
    }

    public function headings(): array
    {
        if ($this->type === 'instructor') {
            return [
                'Nama Lengkap',
                'Email',
            ];
        }

        return [
            'NIS',
            'Nama Lengkap',
            'Email',
            'Jenis Kelamin',
            'No HP',
        ];
    }

    public function array(): array
    {
        if ($this->type === 'instructor') {
            return [
                [
                    'Ahmad Fauzi, S.Pd',
                    'ahmad.fauzi@smkwikrama.sch.id',
                ],
                [
                    'Dewi Sartika, M.Pd',
                    'dewi.sartika@smkwikrama.sch.id',
                ],
            ];
        }

        return [
            [
                '10245001',
                'Budi Santoso',
                'budi.santoso@smkwikrama.sch.id',
                'L',
                '081234567890',
            ],
            [
                '10245002',
                'Siti Aminah',
                'siti.aminah@smkwikrama.sch.id',
                'P',
                '081298765432',
            ],
        ];
    }
}
