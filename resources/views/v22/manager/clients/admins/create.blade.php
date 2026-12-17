@extends('manager.layouts.main')

@section('title', 'Nuevo administrador')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Nuevo administrador de {{ $client->client_display }}</h3>
        </div>
        <div class="card-body pt-0">
            @include('manager.clients.admins._form', ['action' => route('manager.clients.admins.store', $client), 'client' => $client, 'admin' => null])
        </div>
    </div>
@endsection
