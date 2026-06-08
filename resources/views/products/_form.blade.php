@csrf
@php
    $selectedCategoryId = old('category_id', $product->category_id ?? '');
    $selectedCategoryCode = $categories->firstWhere('id', (int) $selectedCategoryId)?->code ?? '';
    $productNumber = old('product_number', $product->product_number ?? (isset($product->code) ? substr($product->code, -3) : ''));
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Kategori Produk</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" data-code="{{ $category->code }}" @selected((string) $selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kode Kategori</label>
        <input type="text" id="category_code" class="form-control" value="{{ $selectedCategoryCode }}" readonly>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nomor Produk</label>
        <input type="text" name="product_number" class="form-control" value="{{ $productNumber }}" inputmode="numeric" maxlength="3" pattern="\d{3}" placeholder="Contoh: 010" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
<script>
    $(function () {
        const $category = $('#category_id');
        const $categoryCode = $('#category_code');

        function syncCategoryCode() {
            $categoryCode.val($category.find(':selected').data('code') || '');
        }

        $category.on('change', syncCategoryCode);
        syncCategoryCode();
    });
</script>
@endpush
