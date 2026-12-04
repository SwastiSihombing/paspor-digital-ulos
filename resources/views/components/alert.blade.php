@props(['jenis' => 'sukses'])

@php
    $gaya = [
        'sukses' => 'border-emerald-300 bg-emerald-50 text-emerald-900',
        'gagal' => 'border-red-300 bg-red-50 text-red-900',
    ][$jenis];
@endphp

<div role="alert" {{ $attributes->class("rounded-md border px-4 py-3 text-sm {$gaya}") }}>
    {{ $slot }}
</div>
