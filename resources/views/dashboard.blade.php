@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="page-title mb-3">Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card metric-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Produk</p>
                    <h2 class="h3 mb-0">{{ number_format($totalProducts) }}</h2>
                </div>
                <i class="bi bi-box-seam fs-1 text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card metric-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Stok Masuk</p>
                    <h2 class="h3 mb-0">{{ number_format($totalStockIn) }}</h2>
                </div>
                <i class="bi bi-arrow-down-circle fs-1 text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card metric-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Stok Keluar</p>
                    <h2 class="h3 mb-0">{{ number_format($totalStockOut) }}</h2>
                </div>
                <i class="bi bi-arrow-up-circle fs-1 text-danger"></i>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<div class="card table-card mb-4">
    <div class="card-header bg-white fw-semibold">Master Data</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('categories.index') }}" class="text-decoration-none">
                    <div class="border rounded-2 p-3 h-100 bg-light">
                        <div class="fw-semibold text-dark"><i class="bi bi-tags me-2 text-primary"></i>Kategori Produk</div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('products.index') }}" class="text-decoration-none">
                    <div class="border rounded-2 p-3 h-100 bg-light">
                        <div class="fw-semibold text-dark"><i class="bi bi-box-seam me-2 text-success"></i>Daftar Produk</div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('users.index') }}" class="text-decoration-none">
                    <div class="border rounded-2 p-3 h-100 bg-light">
                        <div class="fw-semibold text-dark"><i class="bi bi-people me-2 text-warning"></i>Manajemen User</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card table-card mb-4">
    <div class="card-header bg-white fw-semibold">Barang Keluar Terbaru</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestStockOut as $transaction)
                        <tr>
                            <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $transaction->product->name }}</td>
                            <td>{{ $transaction->product->category->name }}</td>
                            <td class="text-end"><span class="badge bg-danger">{{ $transaction->quantity }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada barang keluar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card table-card">
            <div class="card-header bg-white fw-semibold">Stok Rendah (&lt; 10)</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Stok</th></tr></thead>
                        <tbody>
                            @forelse($lowStocks as $product)
                                <tr><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td class="text-end"><span class="badge bg-warning text-dark">{{ $product->stock }}</span></td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada stok rendah.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card table-card">
            <div class="card-header bg-white fw-semibold">Stok Tertinggi</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Stok</th></tr></thead>
                        <tbody>
                            @forelse($highStocks as $product)
                                <tr><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td class="text-end"><span class="badge bg-success">{{ $product->stock }}</span></td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
