<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtracurricularCatalogGuestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_extracurricular_catalog(): void
    {
        $response = $this->get(route('student.extracurriculars.index'));

        $response->assertStatus(200);
        $response->assertSee('Katalog');
    }

    public function test_guest_apply_redirects_to_login(): void
    {
        $response = $this->post(route('student.extracurriculars.apply', 1));

        $response->assertRedirect(route('login'));
    }

    public function test_homepage_displays_featured_tabs_for_all_four_categories(): void
    {
        Extracurricular::create([
            'name' => 'Basket',
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);
        Extracurricular::create([
            'name' => 'Flutter Club',
            'category' => Extracurricular::CATEGORY_PRODUKTIF,
            'sub_category' => 'PPLG',
            'schedule' => 'Selasa, 15:30 - 17:00',
        ]);
        Extracurricular::create([
            'name' => 'Seni Angklung',
            'category' => Extracurricular::CATEGORY_SENI_BUDAYA,
            'sub_category' => 'Kesenian',
            'schedule' => 'Rabu, 15:30 - 17:00',
        ]);
        Extracurricular::create([
            'name' => 'Seni Merajut',
            'category' => Extracurricular::CATEGORY_KEPUTRIAN,
            'sub_category' => 'Keterampilan',
            'schedule' => 'Jumat, 11:30 - 13:00',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-home-category-tab="'.Extracurricular::CATEGORY_EXTRACURRICULAR.'"', false)
            ->assertSee('data-home-category-tab="Produktif"', false)
            ->assertSee('data-home-category-tab="Seni Budaya"', false)
            ->assertSee('data-home-category-tab="Keputrian"', false)
            ->assertSee('Basket')
            ->assertSee('Flutter Club')
            ->assertSee('Seni Angklung')
            ->assertSee('Seni Merajut');
    }

    public function test_homepage_displays_top_achieving_students_ranked_by_count_and_level(): void
    {
        $ekskul = Extracurricular::create([
            'name' => 'Basket',
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);

        $siti = Student::create([
            'user_id' => User::factory()->create(['role' => 'student'])->id,
            'nis' => '200001',
            'full_name' => 'Siti Juara Umum',
            'grade_class' => 'XI PPLG 1',
            'gender' => 'P',
        ]);
        $budi = Student::create([
            'user_id' => User::factory()->create(['role' => 'student'])->id,
            'nis' => '200002',
            'full_name' => 'Budi Nasional',
            'grade_class' => 'XI TJKT 1',
            'gender' => 'L',
        ]);
        $andi = Student::create([
            'user_id' => User::factory()->create(['role' => 'student'])->id,
            'nis' => '200003',
            'full_name' => 'Andi Sekolah',
            'grade_class' => 'X DKV 1',
            'gender' => 'L',
        ]);

        $ach1 = Achievement::create([
            'extracurricular_id' => $ekskul->id,
            'event_name' => 'Lomba Kota',
            'level' => 'Kota/Kabupaten',
            'rank' => 'Juara 1',
            'achieved_date' => '2026-10-01',
        ]);
        $ach2 = Achievement::create([
            'extracurricular_id' => $ekskul->id,
            'event_name' => 'Lomba Provinsi',
            'level' => 'Provinsi',
            'rank' => 'Juara 2',
            'achieved_date' => '2026-11-01',
        ]);
        $ach3 = Achievement::create([
            'extracurricular_id' => $ekskul->id,
            'event_name' => 'Kejuaraan Nasional',
            'level' => 'Nasional',
            'rank' => 'Medali Emas',
            'achieved_date' => '2026-11-15',
        ]);
        $ach4 = Achievement::create([
            'extracurricular_id' => $ekskul->id,
            'event_name' => 'Turnamen Antar Kelas',
            'level' => 'Sekolah',
            'rank' => 'Juara 1',
            'achieved_date' => '2026-11-20',
        ]);

        // Siti: 2 prestasi; Budi: 1 prestasi Nasional; Andi: 1 prestasi Sekolah
        $siti->achievements()->sync([$ach1->id, $ach2->id]);
        $budi->achievements()->sync([$ach3->id]);
        $andi->achievements()->sync([$ach4->id]);

        $top = Student::topAchievers(4);
        $this->assertSame(['Siti Juara Umum', 'Budi Nasional', 'Andi Sekolah'], $top->pluck('full_name')->all());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Siswa Berprestasi Unggulan')
            ->assertSee('id="top-student-modal"', false)
            ->assertSeeInOrder(['Siti Juara Umum', 'Budi Nasional', 'Andi Sekolah']);
    }

    public function test_extracurricular_detail_modal_and_payload_render_on_catalog_and_homepage(): void
    {
        $instructor = User::factory()->create([
            'name' => 'Pak Hendra Pembina',
            'role' => 'instructor',
        ]);

        $ekskul = Extracurricular::create([
            'name' => 'Robotik Wikrama',
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Teknologi',
            'description' => 'Deskripsi lengkap kegiatan riset robotik dan otomasi industri siswa.',
            'schedule' => 'Rabu, 15:30 - 17:00',
            'user_id' => $instructor->id,
        ]);

        Achievement::create([
            'extracurricular_id' => $ekskul->id,
            'event_name' => 'Kontes Robot Nasional',
            'level' => 'Nasional',
            'rank' => 'Juara 1',
            'achieved_date' => '2026-11-10',
        ]);

        $payload = $ekskul->load(['instructor', 'achievements'])->toModalPayload();
        $this->assertSame('Robotik Wikrama', $payload['name']);
        $this->assertSame('Pak Hendra Pembina', $payload['instructor_name']);
        $this->assertSame('Teknologi', $payload['sub_category']);
        $this->assertSame(1, $payload['achievements_count']);
        $this->assertSame('Kontes Robot Nasional', $payload['achievements'][0]['event_name']);

        $this->get(route('student.extracurriculars.index'))
            ->assertOk()
            ->assertSee('id="extracurricular-detail-modal"', false)
            ->assertSee('data-extracurricular-card', false)
            ->assertSee('Kontes Robot Nasional')
            ->assertSee('Deskripsi lengkap kegiatan riset robotik dan otomasi industri siswa.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="extracurricular-detail-modal"', false)
            ->assertSee('data-extracurricular-card', false)
            ->assertSee('Kontes Robot Nasional');
    }
}
