<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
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
            ->assertSee('data-home-category-tab="Extracurricular"', false)
            ->assertSee('data-home-category-tab="Produktif"', false)
            ->assertSee('data-home-category-tab="Seni Budaya"', false)
            ->assertSee('data-home-category-tab="Keputrian"', false)
            ->assertSee('Basket')
            ->assertSee('Flutter Club')
            ->assertSee('Seni Angklung')
            ->assertSee('Seni Merajut');
    }
}
