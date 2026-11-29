@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @error($name) aria-invalid="true" @enderror
        {{ $attributes }}
    >
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
