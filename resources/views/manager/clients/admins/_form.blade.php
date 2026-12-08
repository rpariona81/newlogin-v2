{{-- Variables: $action (URL), $client (Client), $admin (User o null) --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($admin)
        @method('PUT')
    @endif

    <div class="row g-6 mb-6">
        <div class="col-md-6">
            <x-manager.field name="firstname" label="Nombres" :value="$admin?->firstname" maxlength="255" autocomplete="off" required />
        </div>
        <div class="col-md-6">
            <x-manager.field name="lastname" label="Apellidos" :value="$admin?->lastname" maxlength="255" autocomplete="off" required />
        </div>
    </div>

    <div class="mb-6">
        <x-manager.field name="email" type="email" label="Correo electrónico" :value="$admin?->email" maxlength="255" autocomplete="off" required />
    </div>

    @unless ($admin)
        <div class="mb-8">
            <label for="password" class="form-label fw-semibold">
                Contraseña inicial <span class="text-muted fw-normal">(opcional)</span>
            </label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                class="form-control @error('password') is-invalid @enderror" />
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @else
                <div class="text-muted fs-7 mt-1">
                    Mínimo 8 caracteres, con letras y números. Si la dejas vacía, se le envía una invitación por correo
                    para que cree la suya (recomendado).
                </div>
            @enderror
        </div>
    @endunless

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">{{ $admin ? 'Guardar cambios' : 'Crear administrador' }}</button>
        <a href="{{ route('manager.clients.admins.index', $client) }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
