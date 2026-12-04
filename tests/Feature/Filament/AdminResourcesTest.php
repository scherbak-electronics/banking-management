<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResourcesTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_indexes_render_with_safe_data_actions(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/monobank-connections')
            ->assertOk()
            ->assertSee('Підключити Monobank');

        $this->get('/admin/bank-accounts')
            ->assertOk()
            ->assertSee('Отримати рахунки');

        $this->get('/admin/transactions')
            ->assertOk()
            ->assertSee('Отримати виписку');

        $this->get('/admin/counterparties')
            ->assertOk();

        $this->get('/admin/exports')
            ->assertOk()
            ->assertSee('Отримати звіт');
    }

    public function test_supported_create_forms_use_domain_specific_actions(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/monobank-connections/create')
            ->assertOk()
            ->assertSee('Підключити');

        $this->get('/admin/exports/create')
            ->assertOk()
            ->assertSee('Отримати звіт');
    }

    public function test_imported_resources_do_not_expose_manual_create_or_edit_endpoints(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([
            '/admin/bank-accounts/create',
            '/admin/bank-accounts/1/edit',
            '/admin/transactions/create',
            '/admin/transactions/1/edit',
            '/admin/counterparties/create',
            '/admin/exports/1/edit',
        ] as $url) {
            $this->get($url)->assertNotFound();
        }
    }
}
