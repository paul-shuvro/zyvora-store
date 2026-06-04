<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_reach_dashboard(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Zyvora Customer',
            'email' => 'customer@example.com',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
        ]);
    }

    public function test_customer_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret123'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_credentials_cannot_be_used_on_customer_login(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('Admin12345'),
            'is_admin' => true,
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'Admin12345',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_is_redirected_from_customer_workspace_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('orders.index'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('checkout.create'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_dashboard_contains_the_unified_account_navigation(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Zyvora')
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('orders.index'), false)
            ->assertSee(route('wishlist.index'), false)
            ->assertSee(route('cart.index'), false)
            ->assertSee(route('checkout.create'), false)
            ->assertSee(route('products.index'), false);
    }
}
