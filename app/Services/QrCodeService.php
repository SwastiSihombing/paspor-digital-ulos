<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Satu-satunya tempat pembuatan QR code di aplikasi ini.
 *
 * QR selalu dibuat saat diminta dan tidak disimpan sebagai berkas, sehingga
 * isinya mengikuti alamat (APP_URL) yang sedang dipakai.
 */
class QrCodeService
{
    /**
     * SVG tanpa deklarasi XML, jadi bisa disisipkan langsung ke HTML
     * maupun disimpan sebagai berkas .svg.
     *
     * Tingkat koreksi galat M (sekitar 15%) cukup untuk label kain yang
     * mungkin sedikit kusut atau kotor.
     */
    public function svg(string $isi, int $ukuranPiksel = 300): string
    {
        $penulis = new Writer(new ImageRenderer(
            new RendererStyle($ukuranPiksel, 1),
            new SvgImageBackEnd,
        ));

        $svg = $penulis->writeString($isi, 'UTF-8', ErrorCorrectionLevel::M());

        return preg_replace('/^<\?xml[^>]*>\s*/', '', $svg);
    }
}
