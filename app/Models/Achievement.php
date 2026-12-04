<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'extracurricular_id',
        'event_name',
        'level',
        'rank',
        'achieved_date',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'achieved_date' => 'date',
        ];
    }

    public function extracurricular(): BelongsTo
    {
        return $this->belongsTo(Extracurricular::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'achievement_student')->withTimestamps();
    }

    /**
     * Siapkan payload JSON yang bersih untuk ditampilkan pada modal detail prestasi.
     *
     * @return array{
     *     event_name: string,
     *     rank: string,
     *     level: string,
     *     achieved_date: string,
     *     extracurricular_name: string,
     *     extracurricular_category: ?string,
     *     instructor_name: string,
     *     description: string,
     *     image_url: ?string,
     *     students: list<array{full_name: string, nis: string, grade_class: string, initial: string, photo_url: ?string}>
     * }
     */
    public function toModalPayload(): array
    {
        return [
            'event_name' => $this->event_name,
            'rank' => $this->rank,
            'level' => $this->level,
            'achieved_date' => $this->achieved_date ? $this->achieved_date->format('d F Y') : '-',
            'extracurricular_name' => $this->extracurricular?->name ?? '-',
            'extracurricular_category' => $this->extracurricular?->category ?? null,
            'instructor_name' => $this->extracurricular?->instructor?->name ?? 'Belum ditentukan',
            'description' => $this->description ?: 'Prestasi diraih melalui dedikasi dan kerja keras seluruh anggota tim ekstrakurikuler.',
            'image_url' => $this->image ? Storage::url($this->image) : null,
            'students' => $this->students->map(fn (Student $student): array => [
                'full_name' => $student->full_name,
                'nis' => $student->nis,
                'grade_class' => $student->grade_class ?: '-',
                'initial' => mb_strtoupper(mb_substr($student->full_name, 0, 1)),
                'photo_url' => $student->user?->profile_photo ? Storage::url($student->user->profile_photo) : null,
            ])->values()->all(),
        ];
    }
}
