<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAchievementDataTableTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  list<string>  $columns
     * @param  array{column: int, dir: string}|null  $order
     * @return array<string, mixed>
     */
    private function tableParams(array $columns, ?array $order = null): array
    {
        $payload = [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => '', 'regex' => 'false'],
            'columns' => collect($columns)
                ->map(fn (string $name) => [
                    'data' => $name,
                    'name' => $name,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => ['value' => '', 'regex' => 'false'],
                ])
                ->values()
                ->all(),
        ];

        if ($order !== null) {
            $payload['order'] = [$order];
        }

        return $payload;
    }

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeExtracurricular(string $name): Extracurricular
    {
        return Extracurricular::create([
            'name' => $name,
            'category' => Extracurricular::CATEGORY_EXTRACURRICULAR,
            'sub_category' => 'Olahraga',
            'schedule' => 'Senin, 15:30 - 17:00',
        ]);
    }

    private function makeAchievement(Extracurricular $extracurricular, string $eventName, string $level = 'Sekolah', string $rank = 'Juara 1', string $date = '2026-01-01'): Achievement
    {
        return Achievement::create([
            'extracurricular_id' => $extracurricular->id,
            'event_name' => $eventName,
            'level' => $level,
            'rank' => $rank,
            'achieved_date' => $date,
        ]);
    }

    public function test_guest_cannot_access_achievement_data(): void
    {
        $this->get(route('admin.achievements.index'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_achievement_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('admin.achievements.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_achievement_index(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.achievements.index'))
            ->assertOk()
            ->assertSee('achievements-table')
            ->assertSee('Semua Ekskul')
            ->assertSee('Semua Tingkat')
            ->assertSee('Semua Peringkat');
    }

    public function test_admin_gets_datatable_payload(): void
    {
        $this->makeAchievement($this->makeExtracurricular('Basket'), 'Lomba Basket');

        $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.achievements.index'))
            ->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['DT_RowIndex', 'achieved_date_formatted', 'extracurricular_badge', 'event_with_description', 'level_badge', 'rank_badge', 'action'],
                ],
            ]);
    }

    public function test_filters_by_extracurricular_level_and_rank(): void
    {
        $basket = $this->makeExtracurricular('Basket');
        $volly = $this->makeExtracurricular('Volly');

        $this->makeAchievement($basket, 'Lomba Basket', 'Provinsi', 'Juara 1');
        $this->makeAchievement($volly, 'Lomba Volly', 'Provinsi', 'Juara 1');
        $this->makeAchievement($basket, 'Lomba Basket Kota', 'Kota/Kabupaten', 'Juara 2');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.achievements.index', [
                'extracurricular_id' => $basket->id,
                'level' => 'Provinsi',
                'rank' => 'Juara 1',
            ]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Lomba Basket', $response->json('data.0.event_with_description'));
    }

    public function test_search_matches_event_name(): void
    {
        $basket = $this->makeExtracurricular('Basket');

        $this->makeAchievement($basket, 'Lomba Basket Antar Sekolah');
        $this->makeAchievement($basket, 'Turnamen Futsal');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.achievements.index', ['search' => ['value' => 'Futsal']]));

        $response->assertOk();
        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertStringContainsString('Turnamen Futsal', $response->json('data.0.event_with_description'));
    }

    public function test_sort_by_achieved_date_descending(): void
    {
        $basket = $this->makeExtracurricular('Basket');

        $this->makeAchievement($basket, 'Prestasi Lama', 'Sekolah', 'Juara 1', '2026-01-01');
        $this->makeAchievement($basket, 'Prestasi Baru', 'Sekolah', 'Juara 1', '2026-06-01');

        $response = $this->actingAs($this->makeAdmin())
            ->getJson(route('admin.achievements.index', $this->tableParams(
                ['DT_RowIndex', 'achieved_date', 'extracurricular_id', 'event_name', 'level', 'rank', 'action'],
                ['column' => 1, 'dir' => 'desc']
            )));

        $response->assertOk();
        $this->assertStringContainsString('Prestasi Baru', $response->json('data.0.event_with_description'));
        $this->assertStringContainsString('Prestasi Lama', $response->json('data.1.event_with_description'));
    }

    public function test_admin_can_attach_and_update_involved_students_and_detail_modal_renders_payload(): void
    {
        $admin = $this->makeAdmin();
        $basket = $this->makeExtracurricular('Basket');

        $studentA = Student::create([
            'user_id' => User::factory()->create(['role' => 'student'])->id,
            'nis' => '120001',
            'full_name' => 'Rizki Pratama',
            'grade_class' => 'XI PPLG 1',
            'gender' => 'L',
        ]);
        $studentB = Student::create([
            'user_id' => User::factory()->create(['role' => 'student'])->id,
            'nis' => '120002',
            'full_name' => 'Nadia Putri',
            'grade_class' => 'X DKV 2',
            'gender' => 'P',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.achievements.store'), [
                'extracurricular_id' => $basket->id,
                'event_name' => 'Kejuaraan Basket Nasional',
                'level' => 'Nasional',
                'rank' => 'Juara 1',
                'achieved_date' => '2026-11-15',
                'description' => 'Berhasil meraih juara pertama tingkat nasional.',
                'student_ids' => [$studentA->id, $studentB->id],
            ])
            ->assertRedirect(route('admin.achievements.index'))
            ->assertSessionHasNoErrors();

        $achievement = Achievement::where('event_name', 'Kejuaraan Basket Nasional')->firstOrFail();
        $this->assertCount(2, $achievement->students);

        // Pastikan galeri publik & beranda memuat modal detail beserta data siswa yang terlibat
        $this->get(route('achievements.index'))
            ->assertOk()
            ->assertSee('id="achievement-detail-modal"', false)
            ->assertSee('Rizki Pratama')
            ->assertSee('Nadia Putri')
            ->assertSee('2 Siswa Terlibat');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="achievement-detail-modal"', false)
            ->assertSee('Rizki Pratama');

        // Update hanya menyisakan 1 siswa
        $this->actingAs($admin)
            ->put(route('admin.achievements.update', $achievement), [
                'extracurricular_id' => $basket->id,
                'event_name' => 'Kejuaraan Basket Nasional',
                'level' => 'Nasional',
                'rank' => 'Juara 1',
                'achieved_date' => '2026-11-15',
                'description' => 'Deskripsi diperbarui.',
                'student_ids' => [$studentA->id],
            ])
            ->assertRedirect(route('admin.achievements.index'));

        $this->assertSame([$studentA->id], $achievement->fresh()->students->pluck('id')->all());
    }
}
