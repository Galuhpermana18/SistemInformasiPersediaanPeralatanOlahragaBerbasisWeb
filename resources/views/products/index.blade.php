@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="page-title">Daftar Produk</h1>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
    @endif
</div>

<div class="card table-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Data Produk</span>
        <span class="badge bg-light text-dark">{{ $products->count() }} data</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle datatable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td><span class="badge bg-light text-dark">{{ $product->code }}</span></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td><span class="badge {{ $product->stock < 10 ? 'bg-warning text-dark' : 'bg-success' }}">{{ $product->stock }}</span></td>
                            @if(auth()->user()->role === 'admin')
                                <td class="text-end">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
