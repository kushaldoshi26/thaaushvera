<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class OwnerGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_owner_signs_into_the_existing_admin_account(): void
    {
        config(['services.google.owner_email' => 'owner@example.com']);
        $admin = User::factory()->create(['email' => 'owner@example.com', 'role' => 'super_admin', 'is_active' => true]);
        $password = $admin->password;
        $this->mockGoogleIdentity('owner@example.com', true);

        $this->get(route('auth.google.callback'))->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame($password, $admin->fresh()->password);
        $this->assertSame('super_admin', $admin->fresh()->role);
    }

    public function test_a_different_verified_google_account_cannot_sign_in(): void
    {
        config(['services.google.owner_email' => 'owner@example.com']);
        User::factory()->create(['email' => 'other@example.com', 'role' => 'admin', 'is_active' => true]);
        $this->mockGoogleIdentity('other@example.com', true);

        $this->get(route('auth.google.callback'))->assertRedirect('/profile')->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_existing_admin_can_still_sign_in_with_their_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'owner@example.com',
            'role' => 'super_admin',
            'is_active' => true,
            'password' => 'synthetic-admin-password',
        ]);

        $this->post(route('admin.login.post'), [
            'email' => $admin->email,
            'password' => 'synthetic-admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_the_owner_email_must_be_verified_by_google(): void
    {
        config(['services.google.owner_email' => 'owner@example.com']);
        User::factory()->create(['email' => 'owner@example.com', 'role' => 'admin', 'is_active' => true]);
        $this->mockGoogleIdentity('owner@example.com', false);

        $this->get(route('auth.google.callback'))->assertRedirect('/profile')->assertSessionHas('error');
        $this->assertGuest();
    }

    private function mockGoogleIdentity(string $email, bool $verified): void
    {
        $identity = (new GoogleUser)->setRaw(['email_verified' => $verified])
            ->map(['id' => 'synthetic-google-id', 'email' => $email]);
        Socialite::shouldReceive('driver->user')->once()->andReturn($identity);
    }
}
