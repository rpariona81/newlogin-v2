{{-- Estado de carga del botón de envío (data-kt-indicator de Metronic). Uso: @include('auth.partials.loading-script', ['formId' => 'mi_form', 'buttonId' => 'mi_boton']) --}}
<script>
    (function() {
        const form = document.getElementById(@js($formId));
        const btn = document.getElementById(@js($buttonId));
        if (!form || !btn) return;

        form.addEventListener('submit', function() {
            btn.setAttribute('data-kt-indicator', 'on');
            btn.disabled = true;
        });

        // Si el usuario vuelve con el botón "atrás", se restablece el botón
        window.addEventListener('pageshow', function() {
            btn.removeAttribute('data-kt-indicator');
            btn.disabled = false;
        });
    })();
</script>
