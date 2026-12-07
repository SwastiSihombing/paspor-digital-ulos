<?php

namespace Tests\Feature\Publik;

use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    public function test_unknown_page_uses_the_public_404_design(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Paspor Digital Ulos')
            ->assertSee('href="'.route('cek').'"', false);
    }

    public function test_server_error_uses_the_standalone_500_page(): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-galat-server', fn () => throw new RuntimeException('Rusak'));

        $this->get('/uji-galat-server')
            ->assertStatus(500)
            ->assertSee('Maaf, terjadi kesalahan')
            ->assertDontSee('Rusak');
    }
}
