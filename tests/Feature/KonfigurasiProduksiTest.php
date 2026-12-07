<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class KonfigurasiProduksiTest extends TestCase
{
    protected function tearDown(): void
    {
        TrustProxies::flushState();

        parent::tearDown();
    }

    private function bootUlangProvider(): void
    {
        (new AppServiceProvider($this->app))->boot();
    }

    public function test_production_forces_https_for_links_and_qr_urls(): void
    {
        config(['app.url' => 'http://paspor-ulos.test']);
        $this->app['env'] = 'production';
        $this->bootUlangProvider();

        $this->assertStringStartsWith('https://', url('/'));
        $this->assertStringStartsWith('https://', route('paspor.show', ['ulos' => 'PDU-2026-0001', 'src' => 'qr']));
        $this->assertStringStartsWith('https://', asset('build/app.css'));
    }

    public function test_local_environment_does_not_force_https(): void
    {
        config(['app.url' => 'http://localhost:8000']);
        $this->app['env'] = 'local';
        $this->bootUlangProvider();

        $this->assertStringStartsWith('http://', url('/'));
    }

    public function test_trusted_proxy_reveals_the_real_visitor_ip(): void
    {
        config(['app.trusted_proxies' => '*']);
        $this->bootUlangProvider();
        Route::get('/uji-ip', fn (Request $request) => $request->ip());

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
            ->withHeader('X-Forwarded-For', '203.0.113.9')
            ->get('/uji-ip')
            ->assertSeeText('203.0.113.9');
    }

    public function test_forwarded_ip_is_ignored_without_trusted_proxy(): void
    {
        config(['app.trusted_proxies' => null]);
        $this->bootUlangProvider();
        Route::get('/uji-ip', fn (Request $request) => $request->ip());

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
            ->withHeader('X-Forwarded-For', '203.0.113.9')
            ->get('/uji-ip')
            ->assertSeeText('10.0.0.5');
    }

    public function test_errors_never_show_technical_details_when_debug_is_off(): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-galat', fn () => throw new RuntimeException('Rahasia: DB_PASSWORD=abc'));

        $this->get('/uji-galat')
            ->assertStatus(500)
            ->assertSee('Maaf, terjadi kesalahan')
            ->assertDontSee('Rahasia')
            ->assertDontSee('DB_PASSWORD')
            ->assertDontSee('RuntimeException')
            ->assertDontSee('vendor/laravel');
    }

    public function test_example_env_file_is_ready_for_production(): void
    {
        $isi = file_get_contents(base_path('.env.example'));

        foreach (['APP_ENV=production', 'APP_DEBUG=false', 'APP_URL=https://', 'DB_CONNECTION=mysql', 'DB_HOST=', 'DB_DATABASE=',
            'DB_USERNAME=', 'DB_PASSWORD=', 'APP_DEMO_NOTICE=', 'SESSION_SECURE_COOKIE=true', 'TRUSTED_PROXIES='] as $baris) {
            $this->assertStringContainsString($baris, $isi);
        }
        $this->assertMatchesRegularExpression('/^APP_KEY=$/m', $isi, 'APP_KEY contoh harus kosong.');
    }
}
