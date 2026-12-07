@props(['label' => null, 'judul', 'tengah' => false])

<div {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $tengah]) }}>
    @if ($label)
        <p class="text-sm font-semibold tracking-wider text-marun-700 uppercase">{{ $label }}</p>
    @endif
    <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-hitam sm:text-4xl">{{ $judul }}</h2>
    @if ($slot->isNotEmpty())
        <p class="mt-3 text-base leading-relaxed text-stone-600">{{ $slot }}</p>
    @endif
</div>
