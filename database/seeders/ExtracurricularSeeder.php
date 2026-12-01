<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil akun pembina pertama untuk dihubungkan sebagai penanggung jawab
        $instructor = User::where('role', 'instructor')->first();
        $instructorId = $instructor ? $instructor->id : null;

        $ekskuls = [
            [
                'name' => 'Basket',
                'category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bola basket untuk melatih ketangkasan fisik, strategi permainan, dan kerjasama tim.',
                'schedule' => 'Senin, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Volly',
                'category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bola voli untuk pengembangan daya tahan fisik, teknik passing, spike, dan kekompakan tim.',
                'schedule' => 'Rabu, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Badminton',
                'category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bulu tangkis untuk mengasah refleks cepat, stamina, dan penguasaan teknik dasar hingga lanjutan.',
                'schedule' => 'Jumat, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
        ];

        foreach ($ekskuls as $ekskul) {
            Extracurricular::firstOrCreate(
                ['name' => $ekskul['name']],
                $ekskul
            );
        }
    }
}
