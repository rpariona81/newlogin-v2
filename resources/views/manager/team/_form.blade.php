{{-- Variables: $action (URL), $manager (Manager o null) --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($manager)
        @method('PUT')
    @endif

    <div class="row g-6 mb-6">
        <div class="col-md-6">
            <label for="firstname" class="form-label fw-semibold required">Nombres</label>
            <input type="text" id="firstname" name="firstname" maxlength="255" required autocomplete="off"
                value="{{ old('firstname', $manager?->firstname) }}"
                class="form-control @error('firstname') is-invalid @enderror" />
            @error('firstname')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="lastname" class="form-label fw-semibold required">Apellidos</label>
            <input type="text" id="lastname" name="lastname" maxlength="255" required autocomplete="off"
                value="{{ old('lastname', $manager?->lastname) }}"
                class="form-control @error('lastname') is-invalid @enderror" />
            @error('lastname')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-6">
        <label for="email" class="form-label fw-semibold required">Correo electrónico</label>
        <input type="email" id="email" name="email" maxlength="255" required autocomplete="off"
            value="{{ old('email', $manager?->email) }}"
            class="form-control @error('email') is-invalid @enderror" />
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    @unless ($manager)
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
        <button type="submit" class="btn btn-primary">{{ $manager ? 'Guardar cambios' : 'Crear gestor' }}</button>
        <a href="{{ route('manager.team.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
