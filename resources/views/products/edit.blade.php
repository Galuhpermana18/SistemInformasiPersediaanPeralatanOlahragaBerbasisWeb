@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h1 class="page-title mb-3">Edit Produk</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
</div>
@endsection
