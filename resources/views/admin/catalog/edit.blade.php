@extends('admin.layouts.main')

@section('title', 'Etiquetas del libro')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Etiquetas del libro</h3>
        </div>

        <div class="card-body pt-0">
            {{-- Datos del libro: solo lectura (pertenecen al catálogo global) --}}
            <div class="row g-6 mb-8">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Código</label>
                    <input type="text" class="form-control" value="{{ $ebook->ebook_code }}" disabled />
                </div>
                <div class="col-md-9">
                    <label class="form-label fw-semibold">Título</label>
                    <input type="text" class="form-control" value="{{ $ebook->ebook_display ?: $ebook->ebook_title }}"
                        disabled />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Autor</label>
                    <input type="text" class="form-control" value="{{ $ebook->ebook_author }}" disabled />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Editorial</label>
                    <input type="text" class="form-control" value="{{ $ebook->ebook_editorial }}" disabled />
                </div>
            </div>

            <form method="POST" action="{{ route('admin.catalog.update', $ebook) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="client_ebook_tags" class="form-label fw-semibold">
                        Etiquetas <span class="text-muted fw-normal">(sepáralas con comas)</span>
                    </label>
                    <textarea id="client_ebook_tags" name="client_ebook_tags" rows="3" maxlength="500"
                        class="form-control @error('client_ebook_tags') is-invalid @enderror">{{ old('client_ebook_tags', $ebook->client_tags) }}</textarea>
                    @error('client_ebook_tags')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                @if ($tags->isNotEmpty())
                    <div class="mb-8">
                        <div class="text-muted fs-7 mb-2">Etiquetas existentes (haz clic para agregar):</div>
                        @foreach ($tags as $name)
                            <button type="button" class="btn btn-sm btn-light-primary me-1 mb-1"
                                data-add-tag="{{ $name }}">{{ $name }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary">Actualizar etiquetas</button>
                    <a href="{{ route('admin.catalog.show', $ebook) }}" class="btn btn-light">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Agrega la etiqueta elegida al final del campo, sin duplicarla
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-add-tag]');
            if (!btn) return;
            const field = document.getElementById('client_ebook_tags');
            const tag = btn.dataset.addTag;
            const current = field.value.split(',').map(t => t.trim()).filter(Boolean);
            if (!current.some(t => t.toLowerCase() === tag.toLowerCase())) {
                current.push(tag);
                field.value = current.join(', ');
            }
            field.focus();
        });
    </script>
@endsection
