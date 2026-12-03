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
            // Kategori: Extracurricular
            [
                'name' => 'Basket',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bola basket untuk melatih ketangkasan fisik, strategi permainan, dan kerjasama tim.',
                'schedule' => 'Senin, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Volly',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bola voli untuk pengembangan daya tahan fisik, teknik passing, spike, dan kekompakan tim.',
                'schedule' => 'Rabu, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Badminton',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Olahraga',
                'description' => 'Ekstrakurikuler bulu tangkis untuk mengasah refleks cepat, stamina, dan penguasaan teknik dasar hingga lanjutan.',
                'schedule' => 'Jumat, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Pramuka',
                'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
                'sub_category' => 'Kepemimpinan',
                'description' => 'Gerakan Pramuka wajib kelas X untuk pembentukan karakter, kedisiplinan, dan kemandirian siswa.',
                'schedule' => 'Sabtu, 08:00 - 10:00',
                'user_id' => $instructorId,
            ],

            // Kategori: Produktif (3 ekskul)
            [
                'name' => 'Flutter Club',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'sub_category' => 'PPLG',
                'description' => 'Ekstrakurikuler produktif wajib kelas XI bidang pengembangan aplikasi mobile multi-platform modern dengan Flutter.',
                'schedule' => 'Selasa, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Cyber Security Club',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'sub_category' => 'TJKT',
                'description' => 'Ekstrakurikuler produktif bidang keamanan jaringan, analisis kerentanan sistem, dan pertahanan siber.',
                'schedule' => 'Rabu, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Desain Grafis Club',
                'category' => Extracurricular::CATEGORY_PRODUKTIF,
                'sub_category' => 'DKV',
                'description' => 'Ekstrakurikuler produktif bidang desain komunikasi visual, ilustrasi digital, dan perancangan identitas kreatif.',
                'schedule' => 'Kamis, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],

            // Kategori: Seni Budaya (3 ekskul)
            [
                'name' => 'Seni Musik Modern',
                'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
                'sub_category' => 'Kesenian',
                'description' => 'Ekstrakurikuler wajib Seni Budaya untuk mengasah musikalitas, aransemen band, vokal, dan pertunjukan panggung.',
                'schedule' => 'Kamis, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Seni Angklung',
                'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
                'sub_category' => 'Kesenian',
                'description' => 'Ekstrakurikuler pelestarian alat musik tradisional angklung Sunda melalui harmoni nada dan kekompakan ansambel.',
                'schedule' => 'Senin, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Seni Tari',
                'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
                'sub_category' => 'Kesenian',
                'description' => 'Ekstrakurikuler seni gerak tari tradisional Nusantara maupun kreasi modern untuk ekspresi budaya siswa.',
                'schedule' => 'Rabu, 15:30 - 17:00',
                'user_id' => $instructorId,
            ],

            // Kategori: Keputrian (3 ekskul)
            [
                'name' => 'Memasak',
                'category' => Extracurricular::CATEGORY_KEPUTRIAN,
                'sub_category' => 'Keterampilan',
                'description' => 'Ekstrakurikuler wajib khusus siswi perempuan bidang tata boga, kreasi kuliner sehat, dan penyajian hidangan.',
                'schedule' => 'Jumat, 11:30 - 13:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Seni Merangkai Bunga',
                'category' => Extracurricular::CATEGORY_KEPUTRIAN,
                'sub_category' => 'Keterampilan',
                'description' => 'Ekstrakurikuler keputrian seni crafter dan merangkai bunga untuk melatih kepekaan estetika serta kreativitas tangan.',
                'schedule' => 'Jumat, 11:30 - 13:00',
                'user_id' => $instructorId,
            ],
            [
                'name' => 'Seni Merajut',
                'category' => Extracurricular::CATEGORY_KEPUTRIAN,
                'sub_category' => 'Keterampilan',
                'description' => 'Ekstrakurikuler keputrian keterampilan merajut benang menjadi karya fungsional dengan ketelitian dan kesabaran.',
                'schedule' => 'Jumat, 11:30 - 13:00',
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
