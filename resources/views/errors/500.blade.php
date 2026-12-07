{{--
    Sengaja berdiri sendiri: tanpa layout, Vite, route(), atau database, karena
    halaman ini tampil justru ketika salah satu bagian itu sedang bermasalah.
--}}
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Terjadi Kesalahan - Paspor Digital Ulos</title>
        <meta name="description" content="Terjadi kesalahan pada server Paspor Digital Ulos.">
        <meta property="og:title" content="Terjadi Kesalahan - Paspor Digital Ulos">
        <meta property="og:description" content="Terjadi kesalahan pada server Paspor Digital Ulos.">
        <meta name="robots" content="noindex">
        <style>
            * { box-sizing: border-box; }
            body {
                margin: 0; min-height: 100vh; display: flex; flex-direction: column;
                background: #fdfaf3; color: #1c1412;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            }
            header { background: #1c1412; color: #f7f0df; padding: 1.1rem 1rem; font-weight: 600; }
            .garis {
                height: .5rem;
                background-image: repeating-linear-gradient(90deg, #8f1d2c 0 24px, #1c1412 24px 32px, #ebdfc3 32px 36px, #1c1412 36px 44px);
            }
            main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 4rem 1rem; text-align: center; }
            .angka { font-family: Georgia, serif; font-size: 4.5rem; font-weight: 700; color: #ecbfc3; margin: 0; }
            h1 { font-family: Georgia, serif; font-size: 1.9rem; margin: 1rem 0 0; }
            p { max-width: 28rem; margin: 1rem auto 0; line-height: 1.6; color: #57534e; font-size: 1.05rem; }
            a {
                display: inline-block; margin-top: 2rem; padding: .8rem 1.5rem; border-radius: .75rem;
                background: #8f1d2c; color: #fff; font-weight: 600; text-decoration: none;
            }
            a:hover { background: #761624; }
        </style>
    </head>
    <body>
        <header>Paspor Digital Ulos</header>
        <div class="garis"></div>
        <main>
            <div>
                <p class="angka">500</p>
                <h1>Maaf, terjadi kesalahan</h1>
                <p>Server kami sedang mengalami gangguan. Silakan muat ulang halaman ini beberapa saat lagi.</p>
                <a href="/">Ke beranda</a>
            </div>
        </main>
    </body>
</html>
