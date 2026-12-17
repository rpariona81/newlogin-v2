@foreach (['success' => 'success', 'error' => 'danger', 'status' => 'info'] as $key => $type)
    @if (session($key))
        <div class="alert alert-{{ $type }} d-flex align-items-center p-4 mb-8" role="alert">
            <span class="fs-6">{{ session($key) }}</span>
        </div>
    @endif
@endforeach
