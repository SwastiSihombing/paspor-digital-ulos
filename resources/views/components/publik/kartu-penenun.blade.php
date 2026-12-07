@props(['penenun'])

<a href="{{ route('penenun.show', $penenun) }}"
    {{ $attributes->class('group flex flex-col overflow-hidden rounded-2xl border border-krem-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600') }}>
    <x-publik.foto-penenun :penenun="$penenun" class="aspect-[4/3] w-full text-5xl" />
    <div class="flex flex-1 flex-col gap-1 p-5">
        <p class="font-display text-lg font-semibold text-hitam group-hover:text-marun-700">{{ $penenun->nama }}</p>
        <p class="text-sm text-stone-600">{{ $penenun->desa }}, {{ $penenun->kabupaten }}</p>
        @if ($penenun->menerimaBooking())
            <p class="mt-3 inline-flex w-fit items-center gap-1.5 rounded-full bg-krem-100 px-3 py-1 text-xs font-semibold text-marun-800">
                <span class="size-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                Menerima kunjungan
            </p>
        @endif
    </div>
</a>
