@extends('manager.layouts.main')

@section('title', 'Nuevo libro')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.ebooks._form', ['action' => route('manager.ebooks.store'), 'ebook' => null, 'categories' => $categories])
        </div>
    </div>
@endsection
