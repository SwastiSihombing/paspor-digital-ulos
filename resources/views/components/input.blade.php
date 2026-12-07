@props(['name', 'label', 'type' => 'text', 'value' => null, 'bantuan' => null, 'wajib' => false])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium">
        {{ $label }}
        @if ($wajib)
            <span class="text-marun-600" aria-hidden="true">*</span>
        @endif
    </label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if (! in_array($type, ['file', 'password'])) value="{{ old($name, $value) }}" @endif
        @required($wajib)
        {{ $attributes->class([
            'mt-1 block w-full rounded-md text-sm',
            'border-krem-200 bg-white focus:border-marun-600 focus:ring-marun-600 disabled:bg-krem-100 disabled:text-stone-500' => $type !== 'file',
        ]) }}>

    @if ($bantuan)
        <p class="mt-1 text-xs text-stone-500">{{ $bantuan }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
