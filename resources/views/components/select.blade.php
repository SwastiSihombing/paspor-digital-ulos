@props(['name', 'label', 'pilihan', 'value' => null, 'kosong' => null, 'bantuan' => null, 'wajib' => false])

{{-- $pilihan berbentuk [nilai => label]. --}}
<div>
    <label for="{{ $name }}" class="block text-sm font-medium">
        {{ $label }}
        @if ($wajib)
            <span class="text-marun-600" aria-hidden="true">*</span>
        @endif
    </label>

    <select id="{{ $name }}" name="{{ $name }}" @required($wajib)
        {{ $attributes->class('mt-1 block w-full rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600 disabled:bg-krem-100 disabled:text-stone-500') }}>
        @if ($kosong)
            <option value="">{{ $kosong }}</option>
        @endif
        @foreach ($pilihan as $nilai => $teks)
            <option value="{{ $nilai }}" @selected((string) old($name, $value) === (string) $nilai)>{{ $teks }}</option>
        @endforeach
    </select>

    @if ($bantuan)
        <p class="mt-1 text-xs text-stone-500">{{ $bantuan }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
