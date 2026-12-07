@props(['status'])

@php
    // Dipakai untuk status verifikasi penenun, status paspor ulos, dan status booking.
    $gaya = [
        'terverifikasi' => 'bg-emerald-100 text-emerald-800',
        'menunggu' => 'bg-amber-100 text-amber-800',
        'ditolak' => 'bg-red-100 text-red-800',
        'dicabut' => 'bg-red-100 text-red-800',
        'draft' => 'bg-stone-200 text-stone-700',
        'dikonfirmasi' => 'bg-sky-100 text-sky-800',
        'selesai' => 'bg-emerald-100 text-emerald-800',
        'dibatalkan' => 'bg-stone-200 text-stone-700',
    ][$status] ?? 'bg-stone-200 text-stone-700';
@endphp

<span {{ $attributes->class("inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {$gaya}") }}>
    {{ ucfirst($status) }}
</span>
