@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
<h1 class="page-title mb-3">Transaksi Stok</h1>

<div class="card table-card mb-3">
    <div class="card-header bg-white fw-semibold">Input Stok</div>
    <div class="card-body">
        <form action="{{ route('stock.store') }}" method="POST" id="stockTransactionForm">
            @csrf
            <div class="stock-form-grid">
                <div>
                    <label class="form-label">Produk</label>
                    <select name="product_id" id="stockProduct" class="form-select" required>
                        <option value="">Pilih produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-stock="{{ $product->stock }}" @selected(old('product_id') == $product->id)>{{ $product->name }} - stok {{ $product->stock }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Jenis</label>
                    <select name="type" id="stockType" class="form-select" required>
                        <option value="in" @selected(old('type') === 'in')>Stok Masuk</option>
                        <option value="out" @selected(old('type') === 'out')>Stok Keluar</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="quantity" id="stockQuantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
                </div>
                <div>
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="form-label">Catatan</label>
                    <input type="text" name="note" class="form-control" value="{{ old('note') }}" placeholder="Opsional">
                </div>
            </div>
            <div class="stock-form-actions">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<div class="card table-card">
    <div class="card-header bg-white fw-semibold">Riwayat Transaksi</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle datatable-latest stock-history-table">
                <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Stok Awal</th><th>Stok Akhir</th><th>Status</th><th>User</th><th>Catatan</th></tr></thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td data-order="{{ $transaction->transaction_date->format('Y-m-d') }}">{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $transaction->product->name }}</td>
                            <td><span class="badge {{ $transaction->type === 'in' ? 'bg-success' : 'bg-danger' }}">{{ $transaction->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>{{ $transaction->stock_before }}</td>
                            <td><span class="badge {{ $transaction->stock_after > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $transaction->stock_after }}</span></td>
                            <td>
                                @if($transaction->stock_after > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                @endif
                            </td>
                            <td>{{ $transaction->user->name }}</td>
                            <td>{{ $transaction->note ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#stockTransactionForm').on('submit', function (event) {
            const type = $('#stockType').val();
            const quantity = parseInt($('#stockQuantity').val(), 10) || 0;
            const availableStock = parseInt($('#stockProduct option:selected').data('stock'), 10) || 0;

            if (type === 'out' && quantity > availableStock) {
                event.preventDefault();
                alert('Stok tidak mencukupi. Jumlah keluar melebihi stok tersedia.');
            }
        });
    });
</script>
@endpush
