@extends('manager.layouts.main')

@section('title', 'Nueva categoría')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.categories._form', ['action' => route('manager.categories.store'), 'category' => null])
        </div>
    </div>
@endsection
