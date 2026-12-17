@extends('admin.layouts.main')

@section('title', $ebook->ebook_display ?: $ebook->ebook_title)

@section('content')
    @php $title = $ebook->ebook_display ?: $ebook->ebook_title; @endphp

    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4 mb-6">
                <div>
                    <h2 class="fw-bolder mb-1">{{ $title }}</h2>
                    @if ($ebook->ebook_editorial)
                        <div class="text-gray-500 fw-bold fs-5">{{ $ebook->ebook_editorial }}</div>
                    @endif
                    <div class="text-muted fs-7 mt-1">
                        {{ $ebook->ebook_title }}
                        @if ($ebook->ebook_code)
                            [Cód. {{ str_pad($ebook->ebook_code, 6, '0', STR_PAD_LEFT) }}]
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.catalog.edit', $ebook) }}" class="btn btn-light-warning">Editar etiquetas</a>
                    <a href="{{ route('admin.catalog.index') }}" class="btn btn-light">Volver al listado</a>
                </div>
            </div>

            @if ($ebook->ebook_author)
                <h5 class="mb-3">Autor: {{ $ebook->ebook_author }}</h5>
            @endif

            <div class="mb-6">
                @if ($ebook->ebook_year)
                    <span class="badge badge-light-info me-2">Año {{ $ebook->ebook_year }}</span>
                @endif
                @if ($ebook->ebook_pages)
                    <span class="badge badge-light-success me-2">{{ $ebook->ebook_pages }} págs.</span>
                @endif
                @if ($ebook->catalog)
                    <span class="badge badge-light-dark me-2">{{ $ebook->catalog->catalog_name }}</span>
                @endif
            </div>

            <div class="mb-6">
                <div class="fw-bold text-gray-700 mb-2">Etiquetas de tu institución</div>
                @forelse (\App\Models\ClientEbook::splitTags($ebook->client_tags) as $label)
                    <span class="badge badge-light-primary me-1">{{ $label }}</span>
                @empty
                    <span class="text-muted">Sin etiquetas.</span>
                @endforelse
            </div>

            @if ($ebook->ebook_tags)
                <div class="mb-6">
                    <div class="fw-bold text-gray-700 mb-2">Etiquetas generales</div>
                    @foreach (\App\Models\ClientEbook::splitTags($ebook->ebook_tags) as $label)
                        <span class="badge badge-light me-1">{{ $label }}</span>
                    @endforeach
                </div>
            @endif

            <div>
                <div class="fw-bold text-gray-700 mb-2">Descripción</div>
                @if ($ebook->details_text !== '')
                    <div class="text-gray-700">{!! nl2br(e($ebook->details_text)) !!}</div>
                @else
                    <span class="text-muted">Sin información.</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-5 border-0 d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bolder mb-0">Vista del libro</h3>
            @if ($ebook->has_file)
                <a href="{{ route('admin.catalog.download', $ebook) }}" class="btn btn-sm btn-light-primary">Descargar PDF</a>
            @elseif ($ebook->viewer_url)
                <a href="{{ $ebook->viewer_url }}" class="btn btn-sm btn-light-primary" target="_blank" rel="noopener">Abrir en nueva pestaña</a>
            @endif
        </div>
        <div class="card-body pt-0">
            @php
                $viewerUrl = $ebook->has_file ? route('admin.catalog.file', $ebook) : $ebook->viewer_url;
                $downloadUrl = $ebook->has_file ? route('admin.catalog.download', $ebook) : $ebook->viewer_url;
            @endphp

            @if ($viewerUrl)
                <iframe
                    src="{{ $viewerUrl }}"
                    class="w-100 border rounded"
                    style="height: 80vh;"
                    title="Vista del libro {{ $title }}"
                    loading="lazy">
                </iframe>
                <div class="mt-4">
                    <a href="{{ $downloadUrl }}" class="btn btn-sm btn-light-primary" @unless($ebook->has_file) target="_blank" rel="noopener" @endunless>
                        {{ $ebook->has_file ? 'Descargar PDF' : 'Abrir en una pestaña nueva' }}
                    </a>
                </div>
            @else
                <div class="text-muted">Este libro no tiene un archivo disponible.</div>
            @endif
        </div>
    </div>
@endsection
