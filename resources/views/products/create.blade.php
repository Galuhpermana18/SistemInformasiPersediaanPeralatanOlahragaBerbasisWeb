@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<h1 class="page-title mb-3">Tambah Produk</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST">
            @include('products._form')
        </form>
    </div>
</div>
@endsection
