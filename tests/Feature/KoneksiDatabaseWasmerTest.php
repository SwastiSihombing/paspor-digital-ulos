<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Wasmer Edge menyediakan DB_HOST, DB_PORT, DB_NAME, DB_USERNAME, dan DB_PASSWORD,
 * tanpa DB_CONNECTION maupun DB_DATABASE.
 */
class KoneksiDatabaseWasmerTest extends TestCase
{
    private const KUNCI = ['DB_CONNECTION', 'DB_DATABASE', 'DB_NAME'];

    /**
     * Membaca config/database.php dengan variabel lingkungan tertentu saja.
     *
     * @param  array<string, string>  $env
     * @return array<string, mixed>
     */
    private function konfigurasiDengan(array $env): array
    {
        $asli = [];
        foreach (self::KUNCI as $kunci) {
            $asli[$kunci] = [$_ENV[$kunci] ?? null, $_SERVER[$kunci] ?? null, getenv($kunci)];
            unset($_ENV[$kunci], $_SERVER[$kunci]);
            putenv($kunci);
        }
        foreach ($env as $kunci => $nilai) {
            $_ENV[$kunci] = $_SERVER[$kunci] = $nilai;
            putenv("{$kunci}={$nilai}");
        }

        try {
            return require config_path('database.php');
        } finally {
            foreach (array_unique([...self::KUNCI, ...array_keys($env)]) as $kunci) {
                [$nilaiEnv, $server, $getenv] = $asli[$kunci] ?? [null, null, false];
                unset($_ENV[$kunci], $_SERVER[$kunci]);
                putenv($kunci);
                if ($nilaiEnv !== null) {
                    $_ENV[$kunci] = $nilaiEnv;
                }
                if ($server !== null) {
                    $_SERVER[$kunci] = $server;
                }
                if ($getenv !== false) {
                    putenv("{$kunci}={$getenv}");
                }
            }
        }
    }

    public function test_wasmer_variables_select_mysql_and_its_database_name(): void
    {
        $konfigurasi = $this->konfigurasiDengan(['DB_NAME' => 'db_wasmer']);

        $this->assertSame('mysql', $konfigurasi['default']);
        $this->assertSame('db_wasmer', $konfigurasi['connections']['mysql']['database']);
    }

    public function test_explicit_laravel_variables_still_win(): void
    {
        $konfigurasi = $this->konfigurasiDengan([
            'DB_CONNECTION' => 'mariadb',
            'DB_DATABASE' => 'paspor_ulos',
            'DB_NAME' => 'db_wasmer',
        ]);

        $this->assertSame('mariadb', $konfigurasi['default']);
        $this->assertSame('paspor_ulos', $konfigurasi['connections']['mysql']['database']);
    }

    public function test_without_any_database_variable_sqlite_stays_the_default(): void
    {
        $this->assertSame('sqlite', $this->konfigurasiDengan([])['default']);
    }
}
