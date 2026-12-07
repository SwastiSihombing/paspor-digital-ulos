<?php

namespace Tests\Unit;

use App\Services\QrCodeService;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

class QrCodeServiceTest extends TestCase
{
    public function test_it_returns_inline_svg_without_xml_declaration(): void
    {
        $svg = (new QrCodeService)->svg('https://contoh.test/ulos/PDU-2026-0001', 250);

        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringNotContainsString('<?xml', $svg);
        $this->assertStringContainsString('width="250"', $svg);
        $this->assertStringContainsString('height="250"', $svg);
    }

    public function test_different_content_gives_different_qr(): void
    {
        $layanan = new QrCodeService;

        $this->assertNotSame(
            $layanan->svg('https://contoh.test/ulos/PDU-2026-0001'),
            $layanan->svg('https://contoh.test/ulos/PDU-2026-0002'),
        );
    }

    /**
     * Proses terpisah supaya kelas paket QR dimuat dari awal: peringatan
     * deprecated untuk tanda tangan fungsi muncul saat kelas pertama kali dimuat.
     */
    #[RunInSeparateProcess]
    public function test_generating_qr_triggers_no_deprecation_warning(): void
    {
        $peringatan = [];
        set_error_handler(function (int $jenis, string $pesan) use (&$peringatan): bool {
            $peringatan[] = $pesan;

            return true;
        }, E_DEPRECATED | E_USER_DEPRECATED);

        try {
            (new QrCodeService)->svg('https://contoh.test/ulos/PDU-2026-0001');
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $peringatan);
    }
}
