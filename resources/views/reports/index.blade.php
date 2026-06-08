@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="page-title">Laporan Stok</h1>
    {{-- Tombol cetak laporan sementara dinonaktifkan.
    <button type="button" onclick="window.print()" class="btn btn-outline-dark no-print"><i class="bi bi-printer me-1"></i> Cetak</button>
    --}}
</div>

<div class="card table-card mb-3 no-print">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('reports.index') }}" class="btn btn-primary"><i class="bi bi-clipboard-data me-1"></i> Semua Laporan</a>
            <a href="{{ route('reports.stock-in') }}" class="btn btn-outline-success"><i class="bi bi-box-arrow-in-down me-1"></i> Laporan Stok Masuk</a>
            <a href="{{ route('reports.stock-out') }}" class="btn btn-outline-danger"><i class="bi bi-box-arrow-up me-1"></i> Laporan Stok Keluar</a>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card table-card">
    <div class="card-header bg-white">
        <span class="fw-semibold">Data Laporan Stok Masuk dan Keluar</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle datatable-export">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Produk</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Jumlah Transaksi</th>
                        <th>Stok Awal</th>
                        <th>Stok Akhir</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td data-order="{{ $transaction->transaction_date->format('Y-m-d') }}">{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $transaction->product->code }}</td>
                            <td>{{ $transaction->product->name }}</td>
                            <td>{{ $transaction->product->category->name }}</td>
                            <td><span class="badge {{ $transaction->type === 'in' ? 'bg-success' : 'bg-danger' }}">{{ $transaction->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>{{ $transaction->stock_before }}</td>
                            <td><span class="badge {{ $transaction->stock_after > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $transaction->stock_after }}</span></td>
                            <td>{{ $transaction->note ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
