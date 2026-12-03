<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalisasi kolom category pada tabel extracurriculars agar hanya berisi
     * Extracurricular, Produktif, Seni Budaya, dan Keputrian, sambil
     * memindahkan kategori lama yang lebih spesifik ke kolom sub_category.
     */
    public function up(): void
    {
        $subCategoryMappings = [
            'Olahraga',
            'Teknologi',
            'Bahasa & Komunikasi',
            'Kepemimpinan',
            'Sosial & Lingkungan',
        ];

        DB::table('extracurriculars')
            ->whereIn('category', $subCategoryMappings)
            ->update([
                'sub_category' => DB::raw('COALESCE(NULLIF(sub_category, \'\'), category)'),
                'category' => 'Extracurricular',
            ]);

        DB::table('extracurriculars')
            ->where('category', 'Seni & Budaya')
            ->update([
                'category' => 'Seni Budaya',
            ]);

        DB::table('extracurriculars')
            ->where('category', 'Keterampilan & Keputrian')
            ->update([
                'sub_category' => DB::raw('COALESCE(NULLIF(sub_category, \'\'), \'Keterampilan\')'),
                'category' => 'Keputrian',
            ]);

        DB::table('extracurriculars')
            ->where(function ($query): void {
                $query->whereNull('category')
                    ->orWhereNotIn('category', ['Extracurricular', 'Produktif', 'Seni Budaya', 'Keputrian']);
            })
            ->update(['category' => 'Extracurricular']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('extracurriculars')
            ->where('category', 'Extracurricular')
            ->whereNotNull('sub_category')
            ->update([
                'category' => DB::raw('sub_category'),
            ]);

        DB::table('extracurriculars')
            ->where('category', 'Seni Budaya')
            ->update(['category' => 'Seni & Budaya']);

        DB::table('extracurriculars')
            ->where('category', 'Keputrian')
            ->update(['category' => 'Keterampilan & Keputrian']);
    }
};
