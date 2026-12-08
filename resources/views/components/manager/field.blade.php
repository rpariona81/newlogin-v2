@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'maxlength' => null])

{{-- Campo de texto del panel de gestión: etiqueta, input, ayuda y error. Úsalo con <x-manager.field name="..." label="..." :value="..." /> --}}
<label for="{{ $name }}" class="form-label fw-semibold {{ $required ? 'required' : '' }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
    @if ($maxlength) maxlength="{{ $maxlength }}" @endif
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
    @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror />
@if ($hint)
    <div class="text-muted fs-7 mt-1">{{ $hint }}</div>
@endif
@error($name)
    <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">{{ $message }}</div>
@enderror
