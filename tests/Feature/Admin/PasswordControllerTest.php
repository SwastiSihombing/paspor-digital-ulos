<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PasswordControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['admin'])]
    #[TestWith(['verifikator'])]
    public function test_logged_in_user_changes_own_password(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->put(route('admin.password.update'), [
                'password_lama' => 'password',
                'password' => 'sandi-baru-123',
                'password_confirmation' => 'sandi-baru-123',
            ])
            ->assertRedirect(route('admin.password.edit'))
            ->assertSessionHas('sukses', 'Kata sandi berhasil diubah.');

        $this->assertTrue(Hash::check('sandi-baru-123', $user->refresh()->password));
    }

    /**
     * @param  array<string, string>  $isian
     */
    #[TestWith([['password_lama' => 'salah-sandi', 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-baru-123'], 'password_lama', 'Password lama tidak sesuai.'])]
    #[TestWith([['password_lama' => 'password', 'password' => 'pendek', 'password_confirmation' => 'pendek'], 'password', 'Isian kata sandi minimal 8 karakter.'])]
    #[TestWith([['password_lama' => 'password', 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-lain-123'], 'password', 'Konfirmasi kata sandi tidak cocok.'])]
    #[TestWith([['password_lama' => 'password', 'password' => 'password', 'password_confirmation' => 'password'], 'password', 'Isian kata sandi harus berbeda dari password lama.'])]
    #[TestWith([[], 'password_lama', 'Isian password lama wajib diisi.'])]
    public function test_invalid_change_is_rejected_and_password_stays(array $isian, string $kolom, string $pesan): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.password.update'), $isian)
            ->assertSessionHasErrors([$kolom => $pesan]);

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_form_renders_and_is_linked_from_the_sidebar(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.password.edit'))
            ->assertOk()
            ->assertSee('Password lama')
            ->assertSee('href="'.route('admin.password.edit').'"', false);
    }

    public function test_guest_cannot_change_password(): void
    {
        $this->put(route('admin.password.update'), [])->assertRedirect(route('login'));
    }
}
