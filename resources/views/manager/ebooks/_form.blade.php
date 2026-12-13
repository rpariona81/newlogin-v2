{{-- Variables: $action (URL), $ebook (Ebook o null), $categories --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($ebook)
        @method('PUT')
    @endif

    <h5 class="fw-bolder mb-5">Identificación</h5>
    <div class="row g-6 mb-10">
        <div class="col-md-4">
            <x-manager.field name="ebook_code" label="Código" :value="$ebook?->ebook_code" maxlength="50"
                hint="Opcional: si lo dejas vacío se genera uno (LIB-XXXXXXXX)." />
        </div>
        <div class="col-md-4">
            <x-manager.field name="ebook_isbn" label="ISBN" :value="$ebook?->ebook_isbn" maxlength="20" />
        </div>
        <div class="col-md-4">
            <label for="catalog_id" class="form-label fw-semibold">Categoría</label>
            <select id="catalog_id" name="catalog_id" class="form-select @error('catalog_id') is-invalid @enderror">
                <option value="">Sin categoría</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('catalog_id', $ebook?->catalog_id) === $cat->id)>{{ $cat->catalog_name }}</option>
                @endforeach
            </select>
            @error('catalog_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <x-manager.field name="ebook_title" label="Título" :value="$ebook?->ebook_title" maxlength="255" required />
        </div>
        <div class="col-md-6">
            <x-manager.field name="ebook_display" label="Título a mostrar" :value="$ebook?->ebook_display" maxlength="255"
                hint="Si lo dejas vacío se usa el título." />
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Publicación</h5>
    <div class="row g-6 mb-10">
        <div class="col-md-6">
            <x-manager.field name="ebook_author" label="Autor" :value="$ebook?->ebook_author" maxlength="255" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="ebook_editorial" label="Editorial" :value="$ebook?->ebook_editorial" maxlength="255" />
        </div>
        <div class="col-md-3">
            <x-manager.field name="ebook_year" type="number" label="Año" :value="$ebook?->ebook_year" min="1000" :max="now()->year + 1" />
        </div>
        <div class="col-md-3">
            <x-manager.field name="ebook_pages" type="number" label="Páginas" :value="$ebook?->ebook_pages" min="1" max="99999" />
        </div>
        <div class="col-md-3">
            <x-manager.field name="ebook_type" label="Tipo" :value="$ebook?->ebook_type ?? 'Libro'" maxlength="50" />
        </div>
        <div class="col-md-3">
            <x-manager.field name="ebook_format" label="Formato" :value="$ebook?->ebook_format ?? 'PDF'" maxlength="20" />
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Contenido</h5>
    <div class="row g-6 mb-10">
        <div class="col-12">
            <x-manager.field name="ebook_url" type="url" label="Enlace del archivo (URL)" :value="$ebook?->ebook_url" maxlength="2048"
                placeholder="https://…"
                hint="Dirección http(s) externa del PDF (opcional si subes un archivo)." />
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">Archivo PDF actual</label>
            @if ($ebook?->has_file)
                <div class="mb-4 d-flex flex-wrap align-items-center gap-3">
                    <a href="{{ route('manager.ebooks.file', $ebook) }}" target="_blank" rel="noopener" class="btn btn-sm btn-light-primary">
                        Ver PDF
                    </a>
                    <a href="{{ route('manager.ebooks.download', $ebook) }}" class="btn btn-sm btn-light-danger">
                        Descargar PDF
                    </a>
                    @if ($ebook->size_human)
                        <span class="text-muted">{{ $ebook->size_human }}</span>
                    @endif
                </div>
            @else
                <div class="text-muted mb-4">Todavía no hay un archivo.</div>
            @endif

            <label for="ebook_file" class="form-label fw-semibold">
                {{ $ebook?->has_file ? 'Reemplazar archivo PDF' : 'Subir archivo PDF' }}
                <span class="text-muted fw-normal">(PDF, máximo {{ $maxMb ?? config('newlogin.catalog.max_mb', 50) }} MB)</span>
            </label>
            <input type="file" id="ebook_file" name="ebook_file" accept="application/pdf,.pdf"
                data-max-mb="{{ $maxMb ?? config('newlogin.catalog.max_mb', 50) }}"
                class="form-control @error('ebook_file') is-invalid @enderror" />
            <div id="ebook_file_error" class="invalid-feedback d-block" role="alert">@error('ebook_file'){{ $message }}@enderror</div>
        </div>
        <div class="col-12">
            <label for="ebook_details" class="form-label fw-semibold">Descripción</label>
            <textarea id="ebook_details" name="ebook_details" rows="5" maxlength="5000"
                class="form-control @error('ebook_details') is-invalid @enderror">{{ old('ebook_details', $ebook?->details_text) }}</textarea>
            @error('ebook_details')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="text-muted fs-7 mt-1">Texto simple (sin formato). Las líneas en blanco separan párrafos.</div>
        </div>
        <div class="col-12">
            <label for="ebook_tags" class="form-label fw-semibold">
                Etiquetas generales <span class="text-muted fw-normal">(separadas por comas)</span>
            </label>
            <textarea id="ebook_tags" name="ebook_tags" rows="2" maxlength="500"
                class="form-control @error('ebook_tags') is-invalid @enderror">{{ old('ebook_tags', $ebook?->ebook_tags) }}</textarea>
            @error('ebook_tags')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="text-muted fs-7 mt-1">Cada institución puede agregar además sus propias etiquetas.</div>
        </div>
    </div>

    <h5 class="fw-bolder mb-5">Portada y disponibilidad</h5>
    <div class="mb-10">
        @if ($ebook?->cover_url)
            <div class="mb-4">
                <img src="{{ $ebook->cover_url }}" alt="Portada actual" class="mw-150px mh-200px rounded" />
            </div>
            <label class="form-check form-check-custom form-check-solid mb-4">
                <input class="form-check-input" type="checkbox" name="remove_cover" value="1" />
                <span class="form-check-label">Quitar la portada actual</span>
            </label>
        @endif
        <label for="cover" class="form-label fw-semibold">{{ $ebook?->cover_url ? 'Reemplazar portada' : 'Subir portada' }}
            <span class="text-muted fw-normal">(PNG, JPG o WEBP, máximo 2 MB)</span></label>
        <input type="file" id="cover" name="cover" accept="image/png,image/jpeg,image/webp"
            class="form-control mb-8 @error('cover') is-invalid @enderror" />
        @error('cover')
            <div class="invalid-feedback d-block mb-4">{{ $message }}</div>
        @enderror

        <input type="hidden" name="ebook_available" value="0">
        <label class="form-check form-check-custom form-check-solid">
            <input class="form-check-input" type="checkbox" name="ebook_available" value="1"
                @checked((bool) old('ebook_available', $ebook?->ebook_available ?? true)) />
            <span class="form-check-label fw-semibold">Disponible en el catálogo</span>
        </label>
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">{{ $ebook ? 'Guardar cambios' : 'Crear libro' }}</button>
        <a href="{{ route('manager.ebooks.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>

<script>
    // Aviso inmediato si el PDF es demasiado grande (el servidor lo vuelve a validar)
    (function () {
        const input = document.getElementById('ebook_file');
        const error = document.getElementById('ebook_file_error');
        if (!input || !error) return;
        input.addEventListener('change', function () {
            const file = input.files[0];
            const maxMb = Number(input.dataset.maxMb);
            if (file && file.size > maxMb * 1024 * 1024) {
                error.textContent = 'El archivo pesa más de ' + maxMb + ' MB. Elige uno más liviano.';
                input.value = '';
            } else {
                error.textContent = '';
            }
        });
    })();
</script>
