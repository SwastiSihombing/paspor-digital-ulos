@props(['ulos', 'tampilkanPenenun' => false])

@php $foto = $ulos->fotoUtama(); @endphp

<a href="{{ route('paspor.show', $ulos) }}"
    {{ $attributes->class('group flex overflow-hidden rounded-2xl border border-krem-200 bg-white shadow-sm transition hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600') }}>
    @if ($foto)
        <img src="{{ asset('storage/'.$foto->file_path) }}" alt="Ulos {{ $ulos->jenisUlos->nama }} {{ $ulos->kode_paspor }}" loading="lazy"
            class="w-28 shrink-0 object-cover sm:w-32">
    @else
        <div class="pola-motif w-28 shrink-0 sm:w-32" aria-hidden="true"></div>
    @endif
    <div class="flex min-w-0 flex-col gap-1 p-4">
        <p class="font-display font-semibold group-hover:text-marun-700">Ulos {{ $ulos->jenisUlos->nama }}</p>
        <p class="font-mono text-xs tracking-wide text-stone-500">{{ $ulos->kode_paspor }}</p>
        @if ($tampilkanPenenun)
            <p class="text-sm text-stone-600">oleh {{ $ulos->penenun->nama }}</p>
        @endif
        <p class="mt-1 text-sm font-semibold text-marun-700">Lihat paspor &rarr;</p>
    </div>
</a>
