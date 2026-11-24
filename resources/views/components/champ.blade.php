@props(['label' => null, 'name', 'type' => 'text', 'value' => null, 'required' => false])

<div class="rz-field">
    @if ($label)
        <label for="{{ $name }}" class="rz-field__label">
            {{ $label }}
            @if ($required) <span class="rz-required">*</span> @endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}"
                  {{ $attributes->merge(['class' => 'rz-field__input']) }}
                  @if ($required) required @endif>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}"
                {{ $attributes->merge(['class' => 'rz-field__input']) }}
                @if ($required) required @endif>
            {{ $slot }}
        </select>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
               value="{{ old($name, $value) }}"
               {{ $attributes->merge(['class' => 'rz-field__input']) }}
               @if ($required) required @endif>
    @endif

    @error($name)
        <span class="rz-field__error">{{ $message }}</span>
    @enderror
</div>