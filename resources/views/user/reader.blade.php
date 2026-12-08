@extends('user.layouts.main')

@section('title', $title)

@section('content')
    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4 mb-6">
                <div>
                    <span class="badge badge-light-primary mb-2">{{ $kindLabel }}</span>
                    <h2 class="fw-bolder mb-1">{{ $title }}</h2>
                    @if ($subtitle)
                        <div class="text-gray-500 fw-bold fs-5">{{ $subtitle }}</div>
                    @endif
                </div>
                <a href="{{ route('user.catalog') }}" class="btn btn-light">Volver al catálogo</a>
            </div>

            <div class="row g-4 mb-6">
                @foreach ($meta as $label => $value)
                    <div class="col-6 col-md-3">
                        <div class="text-muted fs-7">{{ $label }}</div>
                        <div class="fw-semibold text-gray-800">{{ $value ?: '—' }}</div>
                    </div>
                @endforeach
            </div>

            @if (count($tags))
                <div class="mb-6">
                    @foreach ($tags as $label)
                        <span class="badge badge-light-primary me-1">{{ $label }}</span>
                    @endforeach
                </div>
            @endif

            @if (filled($description))
                <div class="text-gray-700">{!! nl2br(e($description)) !!}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($viewerUrl)
                <object data="{{ $viewerUrl }}" type="application/pdf" class="w-100" style="height: 80vh;">
                    <p>
                        Este navegador no puede mostrar el PDF en línea.
                        <a href="{{ $downloadUrl ?? $viewerUrl }}" target="_blank" rel="noopener">Ábrelo o descárgalo aquí</a>.
                    </p>
                </object>

                @if ($downloadUrl)
                    <div class="mt-4">
                        <a href="{{ $downloadUrl }}" class="btn btn-sm btn-light-primary" target="_blank"
                            rel="noopener">{{ $downloadLabel }}</a>
                    </div>
                @endif
            @else
                <div class="text-muted">Este libro no está disponible por el momento.</div>
            @endif
        </div>
    </div>
@endsection
