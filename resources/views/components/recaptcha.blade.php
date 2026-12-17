@props(['action', 'form'])

{{--
    reCAPTCHA v3 (invisible). Va DENTRO del <form>. Al enviar el formulario pide un token a Google con
    la acción indicada y recién entonces envía; así el token es fresco (caduca en pocos minutos y sirve una vez).
    Uso: <x-recaptcha action="manager_login" form="kt_manager_sign_in_form" />
--}}
@if (config('services.recaptcha.enabled') && config('services.recaptcha.site_key'))
    @php $siteKey = config('services.recaptcha.site_key'); @endphp

    <input type="hidden" name="recaptcha_token" value="">

    @error('recaptcha_token')
        <div class="alert alert-danger d-flex align-items-center p-4 mb-6" role="alert">
            <span class="fs-6">{{ $message }}</span>
        </div>
    @enderror
    <div id="recaptcha-js-error-{{ $action }}" class="text-danger fs-7 mb-4" role="alert"></div>

    {{-- Con la insignia oculta, Google exige mostrar este aviso --}}
    <div class="text-muted fs-8 mb-6">
        Este sitio está protegido por reCAPTCHA y se aplican la
        <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de privacidad</a> y los
        <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Términos del servicio</a> de Google.
    </div>

    @once
        <style>.grecaptcha-badge { visibility: hidden; }</style>
        <script src="https://{{ config('services.recaptcha.script_host', 'www.google.com') }}/recaptcha/api.js?render={{ $siteKey }}" async defer></script>
    @endonce

    <script>
        (function() {
            const form = document.getElementById(@js($form));
            if (!form) return;

            const field = form.querySelector('input[name="recaptcha_token"]');
            const message = document.getElementById(@js('recaptcha-js-error-' . $action));
            const button = form.querySelector('[type="submit"]');

            function fail(text) {
                // Reactiva el botón por si otro script lo dejó en estado "cargando"
                if (button) {
                    button.removeAttribute('data-kt-indicator');
                    button.disabled = false;
                }
                if (message) message.textContent = text;
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                if (message) message.textContent = '';

                if (typeof grecaptcha === 'undefined') {
                    fail('No se pudo cargar la verificación. Revisa tu conexión y recarga la página.');
                    return;
                }

                grecaptcha.ready(function() {
                    grecaptcha.execute(@js($siteKey), { action: @js($action) })
                        .then(function(token) {
                            field.value = token;
                            form.submit(); // submit() programático no dispara de nuevo este evento
                        })
                        .catch(function() {
                            fail('No se pudo completar la verificación. Recarga la página e inténtalo de nuevo.');
                        });
                });
            });
        })();
    </script>
@endif
