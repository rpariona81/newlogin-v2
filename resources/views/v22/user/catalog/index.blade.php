@extends('user.layouts.main')

@section('title', 'Catálogo de libros')

@section('content')
    <div class="card mb-6">
        <div class="card-body">
            <form method="GET" action="{{ route('user.catalog') }}" class="d-flex flex-wrap gap-3">
                <input type="search" name="q" value="{{ $q }}" maxlength="100"
                    class="form-control form-control-solid w-300px"
                    placeholder="Buscar por título, autor, código o etiqueta" aria-label="Buscar" />
                <select name="etiqueta" class="form-select form-select-solid w-200px" aria-label="Etiqueta">
                    <option value="">Todas las etiquetas</option>
                    @foreach ($tags as $name)
                        <option value="{{ $name }}" @selected($tag === $name)>{{ $name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Buscar</button>
                @if ($q !== '' || $tag)
                    <a href="{{ route('user.catalog') }}" class="btn btn-light">Limpiar</a>
                @endif
            </form>
        </div>
    </div>

    <p class="text-muted fw-semibold mb-4">Resultados: {{ $items->total() }}</p>

    @if ($items->isEmpty())
        <div class="card">
            <div class="card-body text-center text-muted py-15">
                No se encontraron libros con ese criterio. Prueba con otra expresión.
            </div>
        </div>
    @else
        <div class="row g-6 mb-8">
            @foreach ($items as $item)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100">
                        @if ($item->cover_url)
                            <img src="{{ $item->cover_url }}" alt="Portada de {{ $item->display_title }}" loading="lazy"
                                class="card-img-top" style="height: 200px; object-fit: cover;" />
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light-primary text-primary fw-bolder fs-1"
                                style="height: 200px;" aria-hidden="true">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($item->display_title, 0, 2)) }}
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge badge-light-{{ $item->kind === 'ebook' ? 'primary' : 'info' }}">{{ $item->kind_label }}</span>
                                @if ($item->code_label)
                                    <span class="text-muted fs-8 ms-1">Cód. {{ $item->code_label }}</span>
                                @endif
                            </div>

                            <h4 class="fw-bolder text-gray-900 mb-1">{{ $item->display_title }}</h4>
                            @if ($item->author)
                                <div class="text-gray-600 fs-7 mb-1">{{ $item->author }}</div>
                            @endif
                            @if ($item->editorial)
                                <div class="text-muted fs-7 mb-3">{{ $item->editorial }}</div>
                            @endif

                            <div class="mb-4">
                                @foreach ($item->tag_list as $label)
                                    <span class="badge badge-light me-1">{{ $label }}</span>
                                @endforeach
                            </div>

                            <a href="{{ $item->url }}" class="btn btn-danger mt-auto">Ver libro</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $items->links('pagination::bootstrap-5') }}
    @endif
@endsection
