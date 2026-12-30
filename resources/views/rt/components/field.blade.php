<label for="{{ $name }}">{{ $label }}</label>
<div class="control">
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
           @if ($type !== 'password') value="{{ old($name) }}" @endif
           @if ($autocomplete === 'new-password') minlength="8" @endif
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror required>
    @if ($type === 'password')
        <button type="button" aria-controls="{{ $name }}" aria-label="Show {{ strtolower($label) }}">
            <i data-lucide="eye"></i>
        </button>
    @endif
</div>
@error($name)
    <small role="alert" id="{{ $name }}-error">{{ $message }}</small>
@enderror
