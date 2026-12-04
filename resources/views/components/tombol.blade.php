@props(['varian' => 'utama', 'href' => null, 'type' => 'submit'])

@php
    $gaya = [
        'utama' => 'bg-marun-600 text-white hover:bg-marun-700',
        'sekunder' => 'border-krem-200! bg-white text-hitam hover:bg-krem-100',
        'sukses' => 'bg-emerald-700 text-white hover:bg-emerald-800',
        'bahaya' => 'bg-hitam text-white hover:bg-marun-800',
    ][$varian];

    // Semua varian punya border (transparan) supaya tingginya sama.
    $kelas = "inline-flex items-center justify-center rounded-md border border-transparent px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600 {$gaya}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($kelas) }}>{{ $slot }}</button>
@endif
