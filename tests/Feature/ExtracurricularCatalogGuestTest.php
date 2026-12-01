<?php

namespace Tests\Feature;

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
}
?>