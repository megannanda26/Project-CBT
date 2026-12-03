<?php

namespace App\Imports;

use App\Models\Extracurricular;
use App\Models\ExtracurricularStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Throwable;

class StudentsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsEmptyRows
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
     * Ekstrakurikuler tujuan yang dipilih admin pada form import.
     *
     * Bila diisi, seluruh siswa yang memenuhi syarat langsung terdaftar sebagai
     * anggota aktif (accepted) pada ekstrakurikuler tersebut.
     */
    public function __construct(
        private readonly ?int $extracurricularId = null,
        private readonly ?string $gradeLevel = null,
    ) {
    }

    /**
     * Simpan setiap baris valid sebagai User dan Student dalam transaksi terpisah.
     *
     * Siswa kelas X otomatis didaftarkan ke Pramuka jika tersedia. Bila ekstrakurikuler
     * tujuan dipilih, siswa langsung dibuat dengan status accepted di pivot.
     */
    public function collection(Collection $rows): void
    {
        $selectedExtracurricular = $this->extracurricularId
            ? Extracurricular::find($this->extracurricularId)
            : null;

        foreach ($rows as $index => $row) {
            $rowNumber = 2 + $index;

            $nis = isset($row['nis']) ? trim((string) $row['nis']) : null;
            $fullName = $row['nama_lengkap'] ?? $row['full_name'] ?? $row['nama'] ?? null;
            // Kelas diambil dari dropdown form (wajib untuk siswa); kolom Excel
            // tetap didukung sebagai fallback untuk file template lama.
            $gradeClass = $this->gradeLevel ?: ($row['kelas'] ?? $row['grade_class'] ?? '-');
            $rawGender = $row['jenis_kelamin'] ?? $row['gender'] ?? 'L';
            $gender = strtoupper(trim((string) $rawGender));
            $phone = isset($row['no_hp']) ? trim((string) $row['no_hp']) : ($row['phone_number'] ?? null);

            if (! $nis || ! $fullName) {
                continue;
            }

            if (! in_array($gender, ['L', 'P'], true)) {
                $gender = 'L';
            }

            $email = isset($row['email']) && trim((string) $row['email']) !== ''
                ? strtolower(trim((string) $row['email']))
                : Str::of($fullName)->lower()->replaceMatches('/\s+/', '')->toString().'@smkwikrama.sch.id';

            try {
                DB::transaction(function () use ($nis, $fullName, $email, $gradeClass, $gender, $phone, $selectedExtracurricular): void {
                    $user = User::create([
                        'name' => $fullName,
                        'email' => $email,
                        'password' => Hash::make($nis), // Password otomatis = NIS
                        'role' => 'student',
                    ]);

                    $student = Student::create([
                        'user_id' => $user->id,
                        'nis' => $nis,
                        'full_name' => $fullName,
                        'grade_class' => $gradeClass,
                        'gender' => $gender,
                        'phone_number' => $phone,
                    ]);

                    $student->enrollMandatoryPramuka();

                    if ($selectedExtracurricular) {
                        $canEnrollSelected = $selectedExtracurricular->category !== Extracurricular::CATEGORY_KEPUTRIAN
                            || $gender === 'P';

                        if ($canEnrollSelected) {
                            ExtracurricularStudent::updateOrCreate(
                                [
                                    'student_id' => $student->id,
                                    'extracurricular_id' => $selectedExtracurricular->id,
                                ],
                                [
                                    'registration_status' => 'accepted',
                                    'registered_at' => now(),
                                ]
                            );
                        }
                    }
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
            '*.nis' => ['required', 'distinct', 'unique:students,nis'],
            '*.jenis_kelamin' => ['nullable', 'in:L,P,l,p'],
            '*.gender' => ['nullable', 'in:L,P,l,p'],
        ];
    }

    /**
     * Pesan validasi kustom.
     */
    public function customValidationMessages(): array
    {
        return [
            '*.nis.required' => 'Kolom NIS wajib diisi.',
            '*.nis.distinct' => 'NIS terduplikasi di dalam file Excel.',
            '*.nis.unique' => 'NIS sudah terdaftar di sistem.',
            '*.jenis_kelamin.in' => 'Jenis kelamin hanya boleh L atau P.',
            '*.gender.in' => 'Jenis kelamin hanya boleh L atau P.',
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
