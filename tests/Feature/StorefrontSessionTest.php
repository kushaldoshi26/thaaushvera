<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class StorefrontSessionTest extends TestCase
{
    public function test_logout_clears_the_storefront_session(): void
    {
        $this->actingAs(new User(['role' => 'user']))
            ->withSession(['admin_token' => 'synthetic-session-marker'])
            ->postJson(route('logout'))
            ->assertNoContent()
            ->assertSessionMissing('admin_token');

        $this->assertGuest();
    }

    public function test_public_oauth_diagnostic_route_is_removed(): void
    {
        $this->get('/auth/google/debug')->assertNotFound();
    }

    public function test_customer_cannot_open_the_admin_dashboard(): void
    {
        $this->actingAs(new User(['role' => 'user', 'is_active' => true]))
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('profile', ['intent' => 'admin-login']));
    }

    public function test_admin_profile_redirect_uses_authenticated_session(): void
    {
        $this->actingAs(new User(['role' => 'admin', 'is_active' => true]))
            ->get(route('profile'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
