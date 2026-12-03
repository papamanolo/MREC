<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Guide;
use App\Models\Tool;
use App\Models\User;
use Database\Seeders\GuideSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_published_guides(): void
    {
        $this->seed(GuideSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tu computadora.')
            ->assertSee('Instalar Linux Mint desde una memoria USB');
    }

    public function test_admin_area_requires_authentication(): void
    {
        $this->get('/administracion')->assertRedirect(route('login'));
    }

    public function test_registration_creates_a_normal_account_and_allows_login(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Crea tu cuenta.');

        $this->post(route('register.store'), [
            'name' => 'Estudiante',
            'email' => 'estudiante@example.com',
            'password' => 'clave-segura-123',
            'password_confirmation' => 'clave-segura-123',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'estudiante@example.com')->firstOrFail();

        $this->assertFalse($user->is_admin);
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->post(route('login.store'), [
            'email' => 'estudiante@example.com',
            'password' => 'clave-segura-123',
        ])->assertRedirect(route('home'));
    }

    public function test_normal_accounts_cannot_open_the_admin_panel(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/administracion')
            ->assertForbidden();
    }

    public function test_admin_creation_pages_use_spanish_urls(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/administracion/guias/crear')
            ->assertOk();
    }

    public function test_invalid_admin_credentials_show_a_spanish_error(): void
    {
        $this->post(route('admin.login.store'), [
            'email' => 'tecnico@example.com',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors([
            'email' => 'El correo o la contraseña no son correctos.',
        ]);
    }

    public function test_admin_can_create_a_guide_with_normalized_steps_and_tools(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $category = Category::create([
            'name' => 'Componentes',
            'slug' => 'componentes',
            'description' => 'Reparación de componentes.',
        ]);
        $tool = Tool::create([
            'name' => 'Pulsera antiestática',
            'slug' => 'pulsera-antiestatica',
            'description' => 'Protección para componentes.',
        ]);

        $this->actingAs($user)
            ->post(route('admin.guides.store'), [
                'category_id' => $category->id,
                'title' => 'Instalar memoria RAM',
                'slug' => 'instalar-memoria-ram',
                'excerpt' => 'Una guía de prueba para cambiar memoria.',
                'introduction' => 'Comprueba la compatibilidad antes de comenzar.',
                'level' => 'principiante',
                'duration_minutes' => 20,
                'is_published' => '1',
                'steps' => ['Apaga y desconecta el equipo.', 'Alinea la muesca y coloca el módulo.'],
                'tool_ids' => [$tool->id],
            ])
            ->assertRedirect();

        $guide = Guide::where('slug', 'instalar-memoria-ram')->firstOrFail();

        $this->assertDatabaseCount('guide_steps', 2);
        $this->assertDatabaseHas('guide_steps', [
            'guide_id' => $guide->id,
            'position' => 2,
            'body' => 'Alinea la muesca y coloca el módulo.',
        ]);
        $this->assertDatabaseHas('guide_tool', [
            'guide_id' => $guide->id,
            'tool_id' => $tool->id,
        ]);
        $this->get(route('guides.show', $guide->slug))->assertOk();
    }
}
