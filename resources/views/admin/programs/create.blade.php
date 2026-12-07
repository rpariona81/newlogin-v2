@extends('admin.layouts.main')

@section('title', 'Nuevo programa')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Nuevo programa de estudios</h3>
        </div>
        <div class="card-body pt-0">
            @include('admin.programs._form', ['action' => route('admin.programs.store'), 'program' => null])
        </div>
    </div>
@endsection
