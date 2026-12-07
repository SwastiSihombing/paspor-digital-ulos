@props(['nilai' => null, 'gelap' => false])

{{-- Form GET ke /cek. Kode dinormalkan di server, jadi pengunjung boleh mengetik bebas. --}}
<form method="GET" action="{{ route('cek') }}" {{ $attributes->class('flex flex-col gap-3 sm:flex-row') }}>
    <label for="kode" class="sr-only">Kode paspor</label>
    <input id="kode" name="kode" type="text" value="{{ old('kode', $nilai) }}" placeholder="Contoh: PDU-2026-0001"
        autocomplete="off" autocapitalize="characters" spellcheck="false" inputmode="text" required
        @error('kode') aria-invalid="true" aria-describedby="kode-galat" @enderror
        class="w-full flex-1 rounded-xl border-krem-200 bg-white px-4 py-3 font-mono text-base tracking-wide uppercase placeholder:font-sans placeholder:tracking-normal placeholder:normal-case placeholder:text-stone-400 focus:border-marun-600 focus:ring-marun-600">
    <button type="submit"
        class="inline-flex items-center justify-center gap-2 rounded-xl bg-marun-600 px-6 py-3 font-semibold text-white transition hover:bg-marun-700 focus-visible:outline-2 focus-visible:outline-offset-2 {{ $gelap ? 'focus-visible:outline-krem-100' : 'focus-visible:outline-marun-600' }}">
        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
        </svg>
        Cek Paspor
    </button>
</form>
@error('kode')
    <p id="kode-galat" class="mt-2 text-sm {{ $gelap ? 'text-marun-200' : 'text-red-700' }}">{{ $message }}</p>
@enderror
