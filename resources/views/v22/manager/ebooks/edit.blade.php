@extends('manager.layouts.main')

@section('title', 'Editar libro')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('manager.ebooks._form', ['action' => route('manager.ebooks.update', $ebook), 'ebook' => $ebook, 'categories' => $categories])
        </div>
    </div>
@endsection
