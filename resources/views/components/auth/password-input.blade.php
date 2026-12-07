@props(['name' => 'password', 'placeholder' => 'Contraseña', 'autocomplete' => 'current-password'])

{{-- Campo de contraseña con botón para mostrar/ocultar (SVG inline, sin depender de fuentes de íconos) --}}
<label for="{{ $name }}" class="visually-hidden">{{ $placeholder }}</label>
<div class="position-relative">
    <input type="password" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
        autocomplete="{{ $autocomplete }}" required
        {{ $attributes->class(['form-control', 'bg-transparent', 'pe-12', 'is-invalid' => $errors->has($name)]) }}
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror />
    <button type="button" data-toggle-password="{{ $name }}"
        class="btn btn-icon btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
        aria-label="Mostrar contraseña" aria-pressed="false">
        <svg data-icon="show" class="text-gray-500" width="22" height="22" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
            <circle cx="12" cy="12" r="3" />
        </svg>
        <svg data-icon="hide" class="text-gray-500 d-none" width="22" height="22" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9" />
            <path d="M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2" />
            <path d="M14.1 14.1A3 3 0 0 1 9.9 9.9" />
            <path d="M2 2l20 20" />
        </svg>
    </button>
</div>
@error($name)
    <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">{{ $message }}</div>
@enderror

@once
    <script>
        // Un solo listener para todos los botones de ojo de la página
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-toggle-password]');
            if (!btn) return;
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(show));
            btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
            btn.querySelector('[data-icon="show"]').classList.toggle('d-none', show);
            btn.querySelector('[data-icon="hide"]').classList.toggle('d-none', !show);
        });
    </script>
@endonce
