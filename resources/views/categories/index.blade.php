@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="page-title">Kategori Produk</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
</div>

<div class="card table-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Data Kategori</span>
        <span class="badge bg-light text-dark">{{ $categories->count() }} data</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle datatable">
                <thead><tr><th class="text-center">Kode Kategori</th><th class="text-center">Nama Kategori</th><th class="description-cell">Deskripsi</th><th class="text-center">Jumlah Produk</th><th class="text-end action-cell">Aksi</th></tr></thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td class="text-center"><span class="badge bg-light text-dark">{{ $category->code }}</span></td>
                            <td class="text-center">{{ $category->name }}</td>
                            <td class="description-cell">{{ $category->description ?? '-' }}</td>
                            <td class="text-center">{{ $category->products_count }}</td>
                            <td class="text-end action-cell">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
