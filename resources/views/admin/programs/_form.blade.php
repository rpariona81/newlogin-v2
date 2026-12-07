{{-- Variables: $action (URL), $program (OfferClient o null) --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($program)
        @method('PUT')
    @endif

    <div class="mb-6">
        <label for="career_offered_code" class="form-label fw-semibold">
            Código del programa <span class="text-muted fw-normal">(opcional)</span>
        </label>
        <input type="text" id="career_offered_code" name="career_offered_code" maxlength="20"
            value="{{ old('career_offered_code', $program?->career_offered_code) }}"
            class="form-control w-md-250px @error('career_offered_code') is-invalid @enderror" />
        @error('career_offered_code')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-8">
        <label for="career_offered" class="form-label fw-semibold required">Nombre del programa</label>
        <input type="text" id="career_offered" name="career_offered" maxlength="255" required
            value="{{ old('career_offered', $program?->career_offered) }}"
            class="form-control @error('career_offered') is-invalid @enderror" />
        @error('career_offered')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">{{ $program ? 'Guardar cambios' : 'Crear programa' }}</button>
        <a href="{{ route('admin.programs.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
