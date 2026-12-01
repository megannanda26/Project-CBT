<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Extracurricular extends Model
{
    use HasFactory;

    /**
     * Pilihan kategori ekstrakurikuler yang tersedia.
     *
     * @var list<string>
     */
    public const CATEGORY_OPTIONS = [
        'Olahraga',
        'Seni & Budaya',
        'Keterampilan & Keputrian',
        'Teknologi',
        'Produktif',
        'Bahasa & Komunikasi',
        'Kepemimpinan',
        'Sosial & Lingkungan',
    ];

    /**
     * Pilihan jadwal rutin yang tersedia pada form admin.
     */
    public const SCHEDULE_OPTIONS = [
        'Senin, 15:30 - 17:00',
        'Selasa, 15:30 - 17:00',
        'Rabu, 15:30 - 17:00',
        'Kamis, 15:30 - 17:00',
        'Jumat, 15:30 - 17:00',
        'Sabtu, 08:00 - 10:00',
        'Sabtu, 10:00 - 12:00',
    ];

    protected $fillable = [
        'name',
        'category',
        'description',
        'schedule',
        'user_id',
        'image',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }
}
