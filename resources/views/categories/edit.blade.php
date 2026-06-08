@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<h1 class="page-title mb-3">Edit Kategori</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</div>
@endsection
