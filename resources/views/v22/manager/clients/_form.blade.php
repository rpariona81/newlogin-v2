{{-- Variables: $action (URL), $client (Client o null) --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($client)
        @method('PUT')
    @endif

    <h5 class="fw-bolder mb-5">Datos generales</h5>
    <div class="row g-6 mb-10">
        <div class="col-md-6">
            <x-manager.field name="client_display" label="Nombre para mostrar" :value="$client?->client_display" maxlength="255" required />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_name" label="Nombre corto (único)" :value="$client?->client_name" maxlength="255" required />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_email" type="email" label="Correo electrónico" :value="$client?->client_email" maxlength="255" required />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_ruc_uid" label="RUC / Identificador" :value="$client?->client_ruc_uid" maxlength="30" />
        </div>
        <div class="col-12">
            <x-manager.field name="client_subdomain" label="Host de la institución" :value="$client?->client_subdomain" maxlength="255" required
                hint="Debe coincidir con el host desde el que se registran sus usuarios, sin http:// ni puerto. Ej.: localhost o unap.tudominio.pe" />
        </div>
        {{--  Definición del esquema de la base de datos --}}
        <div class="col-12">
            <x-manager.field name="client_schemadb" label="Esquema de la base de datos" :value="$client?->client_schemadb" maxlength="50"
                hint="Nombre del esquema en la base de datos (e.g., client_1, client_2)." />
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Contacto</h5>
    <div class="row g-6 mb-10">
        <div class="col-md-6">
            <x-manager.field name="client_weburl" label="Sitio web" :value="$client?->client_weburl" maxlength="255" placeholder="www.ejemplo.edu.pe" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_phone" label="Teléfono" :value="$client?->client_phone" maxlength="30" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_country" label="País" :value="$client?->client_country" maxlength="100" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="client_communication" label="Comunicación" :value="$client?->client_communication" maxlength="255"
                hint="Canal de contacto preferido (correo, WhatsApp…)." />
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Licencia y registro</h5>
    <div class="row g-6 mb-10">
        <div class="col-md-4">
            <x-manager.field name="client_date_license" type="date" label="Vence el" :value="$client?->client_date_license?->format('Y-m-d')" />
        </div>
        <div class="col-md-4">
            <x-manager.field name="client_max_users" type="number" label="Límite de usuarios" :value="$client?->client_max_users" min="1"
                hint="Vacío = sin límite registrado." />
        </div>
        <div class="col-md-4">
            <x-manager.field name="client_attention_time" label="Tiempo de atención" :value="$client?->client_attention_time" maxlength="50"
                placeholder="48 horas" hint="Se muestra al registrarse una solicitud." />
        </div>
        <div class="col-12">
            <input type="hidden" name="status" value="0">
            <label class="form-check form-check-custom form-check-solid">
                <input class="form-check-input" type="checkbox" name="status" value="1"
                    @checked((bool) old('status', $client?->status ?? true)) />
                <span class="form-check-label fw-semibold">Institución activa (acepta nuevos registros)</span>
            </label>
            @error('status')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Logo</h5>
    <div class="mb-10">
        @if ($client?->logo_url)
            <div class="mb-4">
                <img src="{{ $client->logo_url }}" alt="Logo actual" class="mw-200px mh-100px" />
            </div>
            <label class="form-check form-check-custom form-check-solid mb-4">
                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" />
                <span class="form-check-label">Quitar el logo actual</span>
            </label>
        @endif
        <label for="logo" class="form-label fw-semibold">{{ $client?->logo_url ? 'Reemplazar logo' : 'Subir logo' }}
            <span class="text-muted fw-normal">(PNG, JPG o WEBP, máximo 2 MB)</span></label>
        <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"
            class="form-control @error('logo') is-invalid @enderror" />
        @error('logo')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">{{ $client ? 'Guardar cambios' : 'Crear institución' }}</button>
        <a href="{{ $client ? route('manager.clients.show', $client) : route('manager.clients.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
