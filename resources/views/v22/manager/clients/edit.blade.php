@extends('manager.layouts.main')

@section('title', 'Editar institución')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.clients._form', ['action' => route('manager.clients.update', $client), 'client' => $client])
        </div>
    </div>
@endsection
