<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_is_visible(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Servicios confiables')
            ->assertSee('Refuerzo escolar');
    }

    public function test_authenticated_user_can_see_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'solicitante@conectalocal.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Panel de gestión');
    }
}
