@props(['teks'])

@php
    // Satu baris satu sumber. Teks di-escape dulu, baru alamat http(s) diubah menjadi tautan,
    // sehingga isian admin tidak bisa menyisipkan HTML.
    $daftarSumber = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $teks))));

    $jadikanTautan = fn (string $baris): string => preg_replace_callback(
        '~https?://[^\s<>"]+~u',
        function (array $cocok): string {
            $alamat = rtrim($cocok[0], '.,;:)');
            $sisa = substr($cocok[0], strlen($alamat));

            return '<a href="'.$alamat.'" target="_blank" rel="noopener noreferrer" '
                .'class="break-all font-medium text-marun-700 underline decoration-marun-200 underline-offset-2 hover:decoration-marun-700">'
                .$alamat.'</a>'.$sisa;
        },
        e($baris),
    );
@endphp

<ol {{ $attributes->class('list-decimal space-y-2 pl-5 text-sm leading-relaxed text-stone-600') }}>
    @foreach ($daftarSumber as $baris)
        <li>{!! $jadikanTautan($baris) !!}</li>
    @endforeach
</ol>
