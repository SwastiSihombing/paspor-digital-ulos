@props(['penenun'])

{{-- Foto penenun, atau inisial nama di atas corak tenun bila belum ada foto. --}}
@if ($penenun->foto)
    <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }}" loading="lazy"
        {{ $attributes->class('object-cover') }}>
@else
    <div role="img" aria-label="Inisial {{ $penenun->nama }}"
        {{ $attributes->class('pola-tenun flex items-center justify-center font-display font-semibold text-krem-50') }}>
        <span aria-hidden="true">{{ mb_strtoupper(mb_substr($penenun->nama, 0, 1)) }}</span>
    </div>
@endif
