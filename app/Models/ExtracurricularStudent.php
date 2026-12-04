<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExtracurricularStudent extends Pivot
{
    /**
     * Tabel pivot yang menyimpan pendaftaran dan status keanggotaan ekskul siswa.
     */
    protected $table = 'extracurricular_student';

    public $incrementing = true;

    protected $fillable = [
        'student_id',
        'extracurricular_id',
        'registration_status',
        'registration_reason',
        'exit_reason',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function extracurricular(): BelongsTo
    {
        return $this->belongsTo(Extracurricular::class);
    }
}
