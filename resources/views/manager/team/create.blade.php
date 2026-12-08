@extends('manager.layouts.main')

@section('title', 'Nuevo gestor')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Nuevo gestor de la plataforma</h3>
        </div>
        <div class="card-body pt-0">
            @include('manager.team._form', ['action' => route('manager.team.store'), 'manager' => null])
        </div>
    </div>
@endsection
