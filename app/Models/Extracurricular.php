<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Extracurricular extends Model
{
    use HasFactory;

    public const CATEGORY_EXTRACURRICULAR = 'Extracurricular';

    public const CATEGORY_PRODUKTIF = 'Produktif';

    public const CATEGORY_SENI_BUDAYA = 'Seni Budaya';

    public const CATEGORY_KEPUTRIAN = 'Keputrian';

    /**
     * Pilihan kategori utama ekstrakurikuler yang tersedia.
     *
     * @var list<string>
     */
    public const CATEGORY_OPTIONS = [
        self::CATEGORY_EXTRACURRICULAR,
        self::CATEGORY_PRODUKTIF,
        self::CATEGORY_SENI_BUDAYA,
        self::CATEGORY_KEPUTRIAN,
    ];

    /**
     * Pilihan sub-kategori detail (bidang minat) ekstrakurikuler.
     *
     * @var list<string>
     */
    public const SUB_CATEGORY_OPTIONS = [
        'Olahraga',
        'Teknologi',
        'Bahasa & Komunikasi',
        'Kepemimpinan',
        'Sosial & Lingkungan',
        'Keterampilan',
        'Kesenian',
        'PPLG',
        'TJKT',
        'DKV',
        'MPLB',
        'PMN',
        'Pariwisata',
    ];

    /**
     * Pilihan jadwal rutin yang tersedia pada form admin.
     *
     * @var list<string>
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
        'sub_category',
        'description',
        'schedule',
        'user_id',
        'image',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'extracurricular_student')
            ->using(ExtracurricularStudent::class)
            ->withPivot(['id', 'registration_status', 'registered_at'])
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ExtracurricularStudent::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    /**
     * Tentukan apakah ekstrakurikuler ini adalah ekskul wajib Pramuka.
     */
    public function isPramuka(): bool
    {
        return $this->category === self::CATEGORY_EXTRACURRICULAR
            && mb_strtolower(trim($this->name)) === 'pramuka';
    }

    /**
     * Cari data ekstrakurikuler Pramuka pada kategori Extracurricular.
     */
    public static function findPramuka(): ?self
    {
        return static::query()
            ->where('category', self::CATEGORY_EXTRACURRICULAR)
            ->whereRaw('LOWER(TRIM(name)) = ?', ['pramuka'])
            ->first();
    }
}
