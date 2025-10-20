@props(['label' => '', 'name', 'type' => 'text', 'value' => ''])
<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    @endif
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'form-control']) }}>
    @error($name)
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
