<x-layouts.publik judul="Cek Paspor Ulos"
    deskripsi="Tidak bisa memindai QR? Ketik kode paspor yang tertera di label ulos untuk memeriksa keaslian dan asal-usulnya.">
    <section class="pola-tenun">
        <div class="mx-auto max-w-2xl px-4 py-16 text-center text-krem-50 sm:px-6 sm:py-20">
            <h1 class="font-display text-4xl font-bold tracking-tight sm:text-5xl">Cek Paspor Ulos</h1>
            <p class="mx-auto mt-4 max-w-lg text-lg text-krem-100/90">
                Ketik kode paspor yang tertera di label ulos untuk melihat penenun, proses, dan keasliannya.
            </p>
        </div>
    </section>

    <section class="mx-auto -mt-10 max-w-2xl px-4 pb-16 sm:px-6">
        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-krem-200 sm:p-8">
            <x-publik.form-cek />
            <p class="mt-3 text-sm text-stone-500">
                Huruf besar atau kecil dan spasi tidak masalah. Contoh: <span class="font-mono">pdu 2026 0001</span> akan dibaca sebagai
                <span class="font-mono">PDU-2026-0001</span>.
            </p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-krem-200 bg-white p-6">
                <h2 class="font-display text-lg font-semibold">Di mana kodenya?</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Kode paspor tercetak di label ulos, tepat di bawah QR code. Formatnya
                    <span class="font-mono font-semibold text-hitam">PDU-tahun-nomor</span>.
                </p>
            </div>
            <div class="rounded-2xl border border-krem-200 bg-white p-6">
                <h2 class="font-display text-lg font-semibold">Lebih cepat dengan QR</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Buka kamera ponsel, arahkan ke QR pada label, lalu ketuk tautan yang muncul. Tidak perlu memasang aplikasi.
                </p>
            </div>
        </div>
    </section>
</x-layouts.publik>
