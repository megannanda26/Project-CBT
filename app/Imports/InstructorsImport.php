<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Throwable;

class InstructorsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsEmptyRows
{
    use SkipsFailures;

    private int $rowsCount = 0;

    /**
     * Baris yang gagal disimpan karena error database (bukan validasi).
     *
     * @var list<array{row: int, attribute: string, errors: list<string>, values: array<string, mixed>}>
     */
    private array $runtimeFailures = [];

    /**
     * Simpan setiap baris valid sebagai User Instruktur dalam transaksi terpisah.
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = 2 + $index;

            $name = $row['nama_lengkap'] ?? $row['nama'] ?? $row['name'] ?? null;
            $email = isset($row['email']) ? strtolower(trim((string) $row['email'])) : null;

            if (! $name || ! $email) {
                continue;
            }

            try {
                DB::transaction(function () use ($name, $email): void {
                    User::create([
                        'name' => trim((string) $name),
                        'email' => $email,
                        'password' => Hash::make('password123'), // Password default = password123
                        'role' => 'instructor',
                    ]);
                });

                $this->rowsCount++;
            } catch (Throwable $exception) {
                $this->runtimeFailures[] = [
                    'row' => $rowNumber,
                    'attribute' => 'database',
                    'errors' => ['Gagal menyimpan akun: '.$exception->getMessage()],
                    'values' => $row->all(),
                ];
            }
        }
    }

    /**
     * Aturan validasi per baris excel.
     */
    public function rules(): array
    {
        return [
            '*.email' => ['required', 'email', 'distinct', 'unique:users,email'],
        ];
    }

    /**
     * Pesan validasi kustom.
     */
    public function customValidationMessages(): array
    {
        return [
            '*.email.required' => 'Kolom Email wajib diisi.',
            '*.email.email' => 'Format email tidak valid.',
            '*.email.distinct' => 'Email terduplikasi di dalam file Excel.',
            '*.email.unique' => 'Email sudah terdaftar di sistem.',
        ];
    }

    public function getRowCount(): int
    {
        return $this->rowsCount;
    }

    /**
     * @return list<array{row: int, attribute: string, errors: list<string>, values: array<string, mixed>}>
     */
    public function getRuntimeFailures(): array
    {
        return $this->runtimeFailures;
    }
}
