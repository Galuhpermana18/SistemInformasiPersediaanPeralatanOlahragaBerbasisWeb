@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Kode Kategori</label>
        <input type="text" name="code" class="form-control text-uppercase" value="{{ old('code', $category->code ?? '') }}" maxlength="3" placeholder="Contoh: SPK" oninput="this.value = this.value.toUpperCase()" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
    </div>
</div>
<div class="mb-3 mt-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
