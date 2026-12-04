@props(['name', 'label', 'value' => null, 'wajib' => false])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium">
        {{ $label }}
        @if ($wajib)
            <span class="text-marun-600" aria-hidden="true">*</span>
        @endif
    </label>

    <textarea id="{{ $name }}" name="{{ $name }}" @required($wajib)
        {{ $attributes->merge(['rows' => 4, 'class' => 'mt-1 block w-full rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600']) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
