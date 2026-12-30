<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <div class="control">
        <i data-lucide="{{ $icon }}"></i>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
               placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" required
               @if ($type !== 'password') value="{{ old($name) }}" @endif
               @if ($autocomplete === 'new-password') minlength="8" @endif
               @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
        @if ($type === 'password')
            <button type="button" aria-controls="{{ $name }}" aria-label="Show {{ strtolower($label) }}" hidden>
                <i data-lucide="eye"></i>
            </button>
        @endif
    </div>
    @error($name)
        <small role="alert" id="{{ $name }}-error">{{ $message }}</small>
    @enderror
</div>
