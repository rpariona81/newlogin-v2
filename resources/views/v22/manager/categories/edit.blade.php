@extends('manager.layouts.main')

@section('title', 'Editar categoría')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.categories._form', ['action' => route('manager.categories.update', $category), 'category' => $category])
        </div>
    </div>
@endsection
