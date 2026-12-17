@extends('admin.layouts.main')

@section('title', 'Editar programa')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Editar programa de estudios</h3>
        </div>
        <div class="card-body pt-0">
            @include('admin.programs._form', ['action' => route('admin.programs.update', $program), 'program' => $program])
        </div>
    </div>
@endsection
