@props(['motif'])

<a href="{{ route('motif.show', $motif) }}"
    {{ $attributes->class('group flex flex-col overflow-hidden rounded-2xl border border-krem-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600') }}>
    @if ($motif->fotoAda())
        <img src="{{ asset('storage/'.$motif->foto) }}" alt="Contoh ulos {{ $motif->nama }}" loading="lazy" class="aspect-[16/9] w-full object-cover">
    @else
        <div class="pola-motif relative aspect-[16/9] w-full" role="img" aria-label="Ilustrasi corak ulos {{ $motif->nama }}">
            <span class="absolute inset-x-4 bottom-4 w-fit rounded-md bg-krem-50/95 px-3 py-1 font-display font-semibold text-marun-800">{{ $motif->nama }}</span>
        </div>
    @endif
    <div class="flex flex-1 flex-col gap-2 p-5">
        <p class="font-display text-lg font-semibold group-hover:text-marun-700">Ulos {{ $motif->nama }}</p>
        <p class="text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit($motif->makna, 110) }}</p>
        <p class="mt-auto pt-2 text-sm font-semibold text-marun-700">Baca maknanya &rarr;</p>
    </div>
</a>
