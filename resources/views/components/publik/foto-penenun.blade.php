@props(['penenun'])

@php
    // Dua huruf dari dua kata pertama nama, misalnya "Rosdiana Simbolon" menjadi "RS".
    $inisial = collect(preg_split('/\s+/u', trim($penenun->nama)))
        ->filter()
        ->take(2)
        ->map(fn (string $kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

{{-- Foto penenun, atau inisial nama di atas corak tenun bila belum ada foto. --}}
@if ($penenun->fotoAda())
    <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }}" loading="lazy"
        {{ $attributes->class('object-cover') }}>
@else
    <div role="img" aria-label="Inisial {{ $penenun->nama }}"
        {{ $attributes->class('pola-tenun flex items-center justify-center font-display font-semibold tracking-wide text-krem-50') }}>
        <span aria-hidden="true">{{ $inisial }}</span>
    </div>
@endif
