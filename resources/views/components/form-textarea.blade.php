@props(['name', 'label', 'value' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        @error($name) aria-invalid="true" @enderror
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
