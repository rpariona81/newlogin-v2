@extends('manager.layouts.main')

@section('title', 'Nueva institución')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.clients._form', ['action' => route('manager.clients.store'), 'client' => null])
        </div>
    </div>
@endsection
