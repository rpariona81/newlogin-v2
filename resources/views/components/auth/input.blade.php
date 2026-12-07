@props(['name', 'type' => 'text', 'placeholder' => '', 'autocomplete' => 'off', 'value' => null])

{{-- Campo de texto de Metronic con label accesible, estado is-invalid y mensaje de error --}}
<label for="{{ $name }}" class="visually-hidden">{{ $placeholder }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
    placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" required
    {{ $attributes->class(['form-control', 'bg-transparent', 'is-invalid' => $errors->has($name)]) }}
    @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror />
@error($name)
    <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">{{ $message }}</div>
@enderror
