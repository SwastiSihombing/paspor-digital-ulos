@props(['href' => null, 'aktif' => false])

@if ($href)
    <a href="{{ $href }}" @if ($aktif) aria-current="page" @endif
        class="block rounded-md px-3 py-2 text-sm font-medium {{ $aktif ? 'bg-marun-600 text-white' : 'text-krem-100 hover:bg-white/10' }}">
        {{ $slot }}
    </a>
@else
    <span aria-disabled="true" class="flex cursor-not-allowed items-center justify-between rounded-md px-3 py-2 text-sm text-stone-500">
        {{ $slot }}
        <span class="text-xs">Segera</span>
    </span>
@endif
