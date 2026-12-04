<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['/admin'])]
    #[TestWith(['/admin/penenun'])]
    #[TestWith(['/admin/penenun/create'])]
    #[TestWith(['/admin/jenis-ulos'])]
    public function test_guest_is_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
    }

    #[TestWith(['/register'])]
    #[TestWith(['/forgot-password'])]
    public function test_disabled_auth_pages_return_404(string $url): void
    {
        $this->get($url)->assertNotFound();
    }

    public function test_posting_to_register_returns_404_and_creates_no_user(): void
    {
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_login_screen_renders_without_register_link(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Kata sandi')
            ->assertDontSee('/register');
    }

    public function test_valid_credentials_log_in_and_redirect_to_admin(): void
    {
        $user = User::factory()->admin()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected_with_indonesian_message(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failed_attempts(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        foreach (range(1, 5) as $percobaan) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam 60 detik.']);

        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_logged_in_user_opening_login_is_redirected_to_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    #[TestWith(['admin'])]
    #[TestWith(['verifikator'])]
    public function test_allowed_role_can_open_dashboard(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]))
            ->get('/admin')
            ->assertOk();
    }

    public function test_unknown_role_is_forbidden(): void
    {
        // make() dipakai karena kolom enum di database menolak role di luar daftar.
        $user = User::factory()->make(['role' => 'tamu']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
}
