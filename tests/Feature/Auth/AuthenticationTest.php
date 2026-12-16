<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($editor)->denies('viewAny', User::class));
    }

    public function test_admin_gets_200_on_user_management(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        User::factory()->editor()->create(['name' => 'Editor Satu']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Admin Utama')
            ->assertSee('Editor Satu');

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
    }

    public function test_users_can_authenticate_and_logout(): void
    {
        $user = User::factory()->admin()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_users_with_invalid_password_remain_guest(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_to_5_attempts_per_minute(): void
    {
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-salah',
            ])->assertSessionHasErrors('email');
        }

        // Percobaan ke-6 tetap ditolak meski kredensial benar.
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_email_is_stored_lowercase_and_login_is_case_insensitive(): void
    {
        $user = User::factory()->create(['email' => 'Admin.Uji@Example.TEST']);

        $this->assertSame('admin.uji@example.test', $user->fresh()->email);

        $this->post(route('login.store'), [
            'email' => 'ADMIN.UJI@EXAMPLE.TEST',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_is_redirected_from_login_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
