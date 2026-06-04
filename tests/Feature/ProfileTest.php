<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_and_update_profile_information(): void
    {
        $customer = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('My Profile');

        $this->actingAs($customer)
            ->patch(route('profile.update'), [
                'name' => 'Updated Customer',
                'email' => 'updated@example.com',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Updated Customer',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_profile_email_must_remain_unique(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $otherCustomer = User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($customer)
            ->patch(route('profile.update'), [
                'name' => $customer->name,
                'email' => $otherCustomer->email,
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_customer_can_update_password_with_current_password(): void
    {
        $customer = User::factory()->create([
            'password' => Hash::make('Current123'),
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->put(route('profile.password.update'), [
                'current_password' => 'Current123',
                'password' => 'Updated123',
                'password_confirmation' => 'Updated123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('Updated123', $customer->fresh()->password));
    }

    public function test_password_update_rejects_incorrect_current_password(): void
    {
        $customer = User::factory()->create([
            'password' => Hash::make('Current123'),
            'is_admin' => false,
        ]);

        $this->actingAs($customer)
            ->put(route('profile.password.update'), [
                'current_password' => 'Wrong123',
                'password' => 'Updated123',
                'password_confirmation' => 'Updated123',
            ])
            ->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $this->assertTrue(Hash::check('Current123', $customer->fresh()->password));
    }

    public function test_admin_cannot_access_customer_profile_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_can_select_a_ready_made_avatar(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->put(route('profile.avatar.update'), [
                'profile_avatar' => 'avatar-04.png',
            ])
            ->assertRedirect();

        $this->assertSame('avatar-04.png', $customer->fresh()->profile_avatar);
        $this->assertStringContainsString('avatar-04.png', $customer->fresh()->profilePictureUrl());
    }

    public function test_customer_cannot_select_an_unknown_avatar(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->put(route('profile.avatar.update'), [
                'profile_avatar' => 'unknown-avatar.png',
            ])
            ->assertSessionHasErrorsIn('profileAvatar', 'profile_avatar');
    }

    public function test_customer_can_upload_and_reset_profile_picture(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->post(route('profile.picture.update'), [
                'profile_image' => UploadedFile::fake()->image('profile.jpg', 500, 500),
            ])
            ->assertRedirect();

        $picturePath = $customer->fresh()->profile_image;

        $this->assertNotNull($picturePath);
        Storage::disk('public')->assertExists($picturePath);

        $this->actingAs($customer)
            ->delete(route('profile.picture.destroy'))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($picturePath);
        $this->assertNull($customer->fresh()->profile_image);
        $this->assertNull($customer->fresh()->profile_avatar);
    }

    public function test_profile_picture_upload_rejects_small_images(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->post(route('profile.picture.update'), [
                'profile_image' => UploadedFile::fake()->image('small.jpg', 100, 100),
            ])
            ->assertSessionHasErrorsIn('profilePicture', 'profile_image');
    }
}
