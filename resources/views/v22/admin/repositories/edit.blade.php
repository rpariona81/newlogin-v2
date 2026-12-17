@extends('admin.layouts.main')

@section('title', 'Editar repositorio')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Información del repositorio</h3>
        </div>

        <div class="card-body pt-0">
            <form method="POST" action="{{ route('admin.repositories.update', $repo) }}" enctype="multipart/form-data"
                novalidate>
                @csrf
                @method('PUT')

                <div class="row g-6">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Código</label>
                        <input type="text" class="form-control" disabled
                            value="{{ $repo->repo_code ?? 'Se genera al subir el primer archivo' }}" />
                    </div>

                    <div class="col-md-8">
                        <label for="repo_title" class="form-label fw-semibold required">Título</label>
                        <input type="text" id="repo_title" name="repo_title" maxlength="255" required
                            value="{{ old('repo_title', $repo->repo_title) }}"
                            class="form-control @error('repo_title') is-invalid @enderror" />
                        @error('repo_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="repo_display" class="form-label fw-semibold">
                            Título a mostrar <span class="text-muted fw-normal">(si lo dejas vacío se usa el título)</span>
                        </label>
                        <input type="text" id="repo_display" name="repo_display" maxlength="255"
                            value="{{ old('repo_display', $repo->repo_display) }}"
                            class="form-control @error('repo_display') is-invalid @enderror" />
                        @error('repo_display')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="repo_isbn" class="form-label fw-semibold">ISBN</label>
                        <input type="text" id="repo_isbn" name="repo_isbn" maxlength="20"
                            value="{{ old('repo_isbn', $repo->repo_isbn) }}"
                            class="form-control @error('repo_isbn') is-invalid @enderror" />
                        @error('repo_isbn')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="repo_author" class="form-label fw-semibold">Autor</label>
                        <input type="text" id="repo_author" name="repo_author" maxlength="255"
                            value="{{ old('repo_author', $repo->repo_author) }}"
                            class="form-control @error('repo_author') is-invalid @enderror" />
                        @error('repo_author')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="repo_editorial" class="form-label fw-semibold">Editorial</label>
                        <input type="text" id="repo_editorial" name="repo_editorial" maxlength="255"
                            value="{{ old('repo_editorial', $repo->repo_editorial) }}"
                            class="form-control @error('repo_editorial') is-invalid @enderror" />
                        @error('repo_editorial')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="repo_year" class="form-label fw-semibold">Año</label>
                        <input type="number" id="repo_year" name="repo_year" min="1000" max="{{ now()->year + 1 }}"
                            value="{{ old('repo_year', $repo->repo_year) }}"
                            class="form-control @error('repo_year') is-invalid @enderror" />
                        @error('repo_year')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="repo_pages" class="form-label fw-semibold">Páginas</label>
                        <input type="number" id="repo_pages" name="repo_pages" min="1" max="99999"
                            value="{{ old('repo_pages', $repo->repo_pages) }}"
                            class="form-control @error('repo_pages') is-invalid @enderror" />
                        @error('repo_pages')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="repo_tags" class="form-label fw-semibold">
                            Etiquetas <span class="text-muted fw-normal">(sepáralas con comas)</span>
                        </label>
                        <textarea id="repo_tags" name="repo_tags" rows="2" maxlength="500"
                            class="form-control @error('repo_tags') is-invalid @enderror">{{ old('repo_tags', $repo->repo_tags) }}</textarea>
                        @error('repo_tags')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        @if ($tags->isNotEmpty())
                            <div class="mt-3">
                                <div class="text-muted fs-7 mb-2">Etiquetas existentes (clic para agregar):</div>
                                @foreach ($tags as $name)
                                    <button type="button" class="btn btn-sm btn-light-primary me-1 mb-1"
                                        data-add-tag="{{ $name }}">{{ $name }}</button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!--begin::Archivo-->
                    <div class="col-12">
                        <div class="separator my-2"></div>
                        <label class="form-label fw-semibold mt-4">Archivo actual</label>
                        @if ($repo->has_file)
                            <div class="mb-4">
                                <a href="{{ route('admin.repositories.download', $repo) }}"
                                    class="btn btn-sm btn-light-danger">Descargar PDF</a>
                                <span class="text-muted ms-2">{{ $repo->size_human }}</span>
                            </div>
                        @else
                            <div class="text-muted mb-4">Todavía no hay un archivo.</div>
                        @endif

                        <label for="repo_file" class="form-label fw-semibold">
                            {{ $repo->has_file ? 'Reemplazar archivo' : 'Subir archivo' }}
                            <span class="text-muted fw-normal">(PDF, máximo {{ $maxMb }} MB)</span>
                        </label>
                        <input type="file" id="repo_file" name="repo_file" accept="application/pdf,.pdf"
                            data-max-mb="{{ $maxMb }}"
                            class="form-control @error('repo_file') is-invalid @enderror" />
                        <div id="repo_file_error" class="invalid-feedback d-block"
                            role="alert">@error('repo_file'){{ $message }}@enderror</div>
                    </div>
                    <!--end::Archivo-->
                </div>

                <div class="d-flex gap-3 mt-8">
                    <button type="submit" class="btn btn-primary">Actualizar datos</button>
                    <a href="{{ route('admin.repositories.index') }}" class="btn btn-light">Volver al listado</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Agrega la etiqueta elegida al final del campo, sin duplicarla
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-add-tag]');
            if (!btn) return;
            const field = document.getElementById('repo_tags');
            const tag = btn.dataset.addTag;
            const current = field.value.split(',').map(t => t.trim()).filter(Boolean);
            if (!current.some(t => t.toLowerCase() === tag.toLowerCase())) {
                current.push(tag);
                field.value = current.join(', ');
            }
            field.focus();
        });

        // Aviso inmediato si el PDF es demasiado grande (el servidor lo vuelve a validar)
        (function() {
            const input = document.getElementById('repo_file');
            const error = document.getElementById('repo_file_error');
            input.addEventListener('change', function() {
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
@endsection
