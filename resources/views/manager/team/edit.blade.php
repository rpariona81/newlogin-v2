@extends('manager.layouts.main')

@section('title', 'Editar gestor')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Editar gestor</h3>
        </div>
        <div class="card-body pt-0">
            @include('manager.team._form', ['action' => route('manager.team.update', $manager), 'manager' => $manager])
        </div>
    </div>
@endsection
