<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $basket = Extracurricular::where('name', 'Basket')->first();
        $volly = Extracurricular::where('name', 'Volly')->first();
        $badminton = Extracurricular::where('name', 'Badminton')->first();

        $achievements = [
            [
                'extracurricular_id' => $basket ? $basket->id : null,
                'event_name' => 'Turnamen Bola Basket Pelajar Walikota Cup',
                'level' => 'Kota/Kabupaten',
                'rank' => 'Juara 1',
                'achieved_date' => now()->subMonths(2),
                'description' => 'Meraih medali emas setelah unggul di babak final dengan skor 68 - 62.',
            ],
            [
                'extracurricular_id' => $volly ? $volly->id : null,
                'event_name' => 'Kejuaraan Bola Voli Antar SMA/SMK Tingkat Provinsi',
                'level' => 'Provinsi',
                'rank' => 'Juara 2',
                'achieved_date' => now()->subMonths(1),
                'description' => 'Meraih medali perak setelah bertanding melawan 24 tim terbaik se-provinsi.',
            ],
            [
                'extracurricular_id' => $badminton ? $badminton->id : null,
                'event_name' => 'O2SN Bulu Tangkis Tunggal Putra',
                'level' => 'Kota/Kabupaten',
                'rank' => 'Medali Emas',
                'achieved_date' => now()->subWeeks(2),
                'description' => 'Memenangkan laga final 2 set langsung dengan skor meyakinkan.',
            ],
        ];

        $sampleStudentIds = Student::limit(3)->pluck('id')->all();

        foreach ($achievements as $item) {
            if ($item['extracurricular_id']) {
                $achievement = Achievement::firstOrCreate(
                    ['event_name' => $item['event_name']],
                    $item
                );

                if ($sampleStudentIds !== []) {
                    $achievement->students()->syncWithoutDetaching($sampleStudentIds);
                }
            }
        }
    }
}
