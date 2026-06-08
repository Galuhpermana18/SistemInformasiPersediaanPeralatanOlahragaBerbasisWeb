@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<h1 class="page-title mb-3">Tambah Kategori</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('categories.store') }}" method="POST">
            @include('categories._form')
        </form>
    </div>
</div>
@endsection
