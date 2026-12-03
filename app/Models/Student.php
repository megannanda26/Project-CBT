<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nis',
        'full_name',
        'grade_class',
        'gender',
        'phone_number',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function extracurriculars(): BelongsToMany
    {
        return $this->belongsToMany(Extracurricular::class, 'extracurricular_student')
            ->using(ExtracurricularStudent::class)
            ->withPivot(['id', 'registration_status', 'registered_at'])
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ExtracurricularStudent::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Ambil tingkat kelas numerik (10, 11, 12) dari string grade_class.
     */
    public function gradeLevel(): ?int
    {
        $normalized = strtoupper(trim((string) $this->grade_class));

        if (preg_match('/^(XII|12)(?:\b|[\s\-\/]|$)/', $normalized) === 1) {
            return 12;
        }

        if (preg_match('/^(XI|11)(?:\b|[\s\-\/]|$)/', $normalized) === 1) {
            return 11;
        }

        if (preg_match('/^(X|10)(?:\b|[\s\-\/]|$)/', $normalized) === 1) {
            return 10;
        }

        return null;
    }

    /**
     * Jumlah total ekskul wajib sesuai jenis kelamin (3 untuk laki-laki, 4 untuk perempuan).
     */
    public function expectedMandatoryCount(): int
    {
        return $this->gender === 'P' ? 4 : 3;
    }

    /**
     * Daftarkan otomatis siswa kelas X ke ekstrakurikuler Pramuka sebagai accepted.
     */
    public function enrollMandatoryPramuka(): ?ExtracurricularStudent
    {
        if ($this->gradeLevel() !== 10) {
            return null;
        }

        $pramuka = Extracurricular::findPramuka();

        if (! $pramuka) {
            return null;
        }

        $existing = $this->enrollments()
            ->where('extracurricular_id', $pramuka->id)
            ->first();

        if ($existing) {
            if ($existing->registration_status === 'rejected') {
                $existing->update([
                    'registration_status' => 'accepted',
                    'registered_at' => $existing->registered_at ?? now(),
                ]);
            }

            return $existing;
        }

        return $this->enrollments()->create([
            'extracurricular_id' => $pramuka->id,
            'registration_status' => 'accepted',
            'registered_at' => now(),
        ]);
    }

    /**
     * Periksa apakah siswa memenuhi syarat dan kuota untuk mendaftar ke ekskul tertentu.
     *
     * @return array{allowed: bool, reason: ?string}
     */
    public function canApplyTo(Extracurricular $extracurricular): array
    {
        $enrollments = $this->relationLoaded('enrollments')
            ? $this->enrollments
            : $this->enrollments()->with('extracurricular')->get();

        $sameEnrollment = $enrollments->firstWhere('extracurricular_id', $extracurricular->id);

        if ($sameEnrollment) {
            if ($sameEnrollment->registration_status === 'accepted') {
                return [
                    'allowed' => false,
                    'reason' => 'Anda sudah aktif terdaftar di ekstrakurikuler '.$extracurricular->name.'.',
                ];
            }

            if ($sameEnrollment->registration_status === 'pending') {
                return [
                    'allowed' => false,
                    'reason' => 'Pendaftaran Anda ke ekstrakurikuler '.$extracurricular->name.' sedang menunggu persetujuan.',
                ];
            }

            if ($sameEnrollment->registration_status === 'exit_request') {
                return [
                    'allowed' => false,
                    'reason' => 'Pengajuan keluar Anda dari ekstrakurikuler '.$extracurricular->name.' sedang diproses.',
                ];
            }
        }

        $activeEnrollments = $enrollments->where('registration_status', '!=', 'rejected');
        $grade = $this->gradeLevel();

        if ($extracurricular->category === Extracurricular::CATEGORY_KEPUTRIAN) {
            if ($this->gender !== 'P') {
                return [
                    'allowed' => false,
                    'reason' => 'Ekstrakurikuler Keputrian hanya khusus untuk siswi perempuan.',
                ];
            }

            $hasKeputrian = $activeEnrollments->contains(
                fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_KEPUTRIAN
            );

            if ($hasKeputrian) {
                return [
                    'allowed' => false,
                    'reason' => 'Anda sudah terdaftar atau sedang mengajukan 1 ekstrakurikuler Keputrian.',
                ];
            }

            return ['allowed' => true, 'reason' => null];
        }

        if ($extracurricular->category === Extracurricular::CATEGORY_PRODUKTIF) {
            if ($grade === null) {
                return [
                    'allowed' => false,
                    'reason' => 'Silakan lengkapi data kelas (X/XI) pada menu Edit Data Diri terlebih dahulu.',
                ];
            }

            if ($grade !== 11) {
                return [
                    'allowed' => false,
                    'reason' => 'Ekstrakurikuler Produktif hanya wajib dan tersedia untuk siswa kelas XI.',
                ];
            }

            $hasProduktif = $activeEnrollments->contains(
                fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_PRODUKTIF
            );

            if ($hasProduktif) {
                return [
                    'allowed' => false,
                    'reason' => 'Anda sudah terdaftar atau sedang mengajukan 1 ekstrakurikuler Produktif.',
                ];
            }

            return ['allowed' => true, 'reason' => null];
        }

        if ($extracurricular->category === Extracurricular::CATEGORY_SENI_BUDAYA) {
            $hasSeniBudaya = $activeEnrollments->contains(
                fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_SENI_BUDAYA
            );

            if ($hasSeniBudaya) {
                return [
                    'allowed' => false,
                    'reason' => 'Anda sudah terdaftar atau sedang mengajukan 1 ekstrakurikuler Seni Budaya.',
                ];
            }

            return ['allowed' => true, 'reason' => null];
        }

        // Kategori Extracurricular (ekskul biasa): kelas X punya slot terpisah untuk Pramuka + 1 ekskul biasa pilihan.
        if ($extracurricular->isPramuka()) {
            if ($grade === null) {
                return [
                    'allowed' => false,
                    'reason' => 'Silakan lengkapi data kelas (X/XI) pada menu Edit Data Diri terlebih dahulu.',
                ];
            }

            if ($grade === 10) {
                return ['allowed' => true, 'reason' => null];
            }
        }

        $hasRegularExtracurricular = $activeEnrollments->contains(function (ExtracurricularStudent $enrollment) use ($grade): bool {
            $ekskul = $enrollment->extracurricular;

            if (! $ekskul || $ekskul->category !== Extracurricular::CATEGORY_EXTRACURRICULAR) {
                return false;
            }

            if ($grade === 10 && $ekskul->isPramuka()) {
                return false;
            }

            return true;
        });

        if ($hasRegularExtracurricular) {
            return [
                'allowed' => false,
                'reason' => 'Anda sudah terdaftar atau sedang mengajukan 1 ekstrakurikuler biasa (Extracurricular).',
            ];
        }

        return ['allowed' => true, 'reason' => null];
    }

    /**
     * Daftar checklist slot ekskul wajib siswa sesuai tingkat kelas dan jenis kelamin.
     *
     * @return list<array{
     *     key: string,
     *     label: string,
     *     description: string,
     *     category: string,
     *     enrollment: ?ExtracurricularStudent,
     *     fulfilled: bool,
     *     in_progress: bool,
     *     is_mandatory_pramuka: bool
     * }>
     */
    public function mandatoryChecklist(): array
    {
        $enrollments = $this->relationLoaded('enrollments')
            ? $this->enrollments
            : $this->enrollments()->with('extracurricular')->get();

        $grade = $this->gradeLevel();

        $findSlot = function (callable $matcher) use ($enrollments): ?ExtracurricularStudent {
            $active = $enrollments
                ->where('registration_status', '!=', 'rejected')
                ->first($matcher);

            if ($active) {
                return $active;
            }

            return $enrollments->first($matcher);
        };

        $slots = [];

        // 1. Wajib 1 ekskul biasa (Extracurricular pilihan, di luar Pramuka untuk kelas X)
        $regularEnrollment = $findSlot(function (ExtracurricularStudent $enrollment) use ($grade): bool {
            $ekskul = $enrollment->extracurricular;

            if (! $ekskul || $ekskul->category !== Extracurricular::CATEGORY_EXTRACURRICULAR) {
                return false;
            }

            if ($grade === 10 && $ekskul->isPramuka()) {
                return false;
            }

            return true;
        });

        $slots[] = [
            'key' => 'extracurricular',
            'label' => 'Ekskul Biasa (Pilihan)',
            'description' => 'Wajib memilih 1 ekstrakurikuler umum sesuai minat.',
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'enrollment' => $regularEnrollment,
            'fulfilled' => $regularEnrollment?->registration_status === 'accepted',
            'in_progress' => in_array($regularEnrollment?->registration_status, ['pending', 'exit_request'], true),
            'is_mandatory_pramuka' => false,
        ];

        // 2. Wajib kelas: Pramuka (X) atau Produktif (XI)
        if ($grade === 10) {
            $pramukaEnrollment = $findSlot(
                fn (ExtracurricularStudent $enrollment): bool => (bool) $enrollment->extracurricular?->isPramuka()
            );

            $slots[] = [
                'key' => 'pramuka',
                'label' => 'Pramuka (Wajib Kelas X)',
                'description' => 'Ekstrakurikuler wajib otomatis untuk seluruh siswa kelas X.',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'enrollment' => $pramukaEnrollment,
                'fulfilled' => $pramukaEnrollment?->registration_status === 'accepted',
                'in_progress' => in_array($pramukaEnrollment?->registration_status, ['pending', 'exit_request'], true),
                'is_mandatory_pramuka' => true,
            ];
        } elseif ($grade === 11) {
            $produktifEnrollment = $findSlot(
                fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_PRODUKTIF
            );

            $slots[] = [
                'key' => 'produktif',
                'label' => 'Ekskul Produktif (Wajib Kelas XI)',
                'description' => 'Wajib memilih 1 ekstrakurikuler bidang produktif.',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'enrollment' => $produktifEnrollment,
                'fulfilled' => $produktifEnrollment?->registration_status === 'accepted',
                'in_progress' => in_array($produktifEnrollment?->registration_status, ['pending', 'exit_request'], true),
                'is_mandatory_pramuka' => false,
            ];
        }

        // 3. Wajib 1 Seni Budaya (semua siswa)
        $seniBudayaEnrollment = $findSlot(
            fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_SENI_BUDAYA
        );

        $slots[] = [
            'key' => 'seni_budaya',
            'label' => 'Seni Budaya (Wajib)',
            'description' => 'Wajib memilih 1 ekstrakurikuler kategori Seni Budaya.',
            'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
            'enrollment' => $seniBudayaEnrollment,
            'fulfilled' => $seniBudayaEnrollment?->registration_status === 'accepted',
            'in_progress' => in_array($seniBudayaEnrollment?->registration_status, ['pending', 'exit_request'], true),
            'is_mandatory_pramuka' => false,
        ];

        // 4. Wajib 1 Keputrian (khusus siswi perempuan)
        if ($this->gender === 'P') {
            $keputrianEnrollment = $findSlot(
                fn (ExtracurricularStudent $enrollment): bool => $enrollment->extracurricular?->category === Extracurricular::CATEGORY_KEPUTRIAN
            );

            $slots[] = [
                'key' => 'keputrian',
                'label' => 'Keputrian (Wajib Siswi)',
                'description' => 'Wajib memilih 1 ekstrakurikuler kategori Keputrian.',
                'category' => Extracurricular::CATEGORY_KEPUTRIAN,
                'enrollment' => $keputrianEnrollment,
                'fulfilled' => $keputrianEnrollment?->registration_status === 'accepted',
                'in_progress' => in_array($keputrianEnrollment?->registration_status, ['pending', 'exit_request'], true),
                'is_mandatory_pramuka' => false,
            ];
        }

        return $slots;
    }
}
