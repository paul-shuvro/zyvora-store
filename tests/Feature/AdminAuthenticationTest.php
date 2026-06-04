<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('Admin12345'),
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'Admin12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Zyvora Admin')
            ->assertSee('Sales Overview')
            ->assertSee('Top Categories')
            ->assertSee(route('admin.products.edit'), false)
            ->assertSee(route('admin.products.create'), false)
            ->assertSee(route('admin.categories.edit'), false)
            ->assertSee(route('admin.hero.edit'), false)
            ->assertSee(route('admin.homepage-sections.edit'), false)
            ->assertSee(route('admin.orders.index'), false);
    }

    public function test_customer_is_redirected_to_admin_login_for_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_to_admin_login_for_admin_routes(): void
    {
        $this->get(route('admin.products.edit'))->assertRedirect(route('admin.login'));
    }
}
