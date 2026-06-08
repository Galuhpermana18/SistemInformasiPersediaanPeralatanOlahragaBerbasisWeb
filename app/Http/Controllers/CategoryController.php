<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori produk.
     */
    public function index()
    {
        $categories = Category::withCount('products')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan form tambah kategori.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/', 'unique:categories,code'],
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [
            'code.regex' => 'Kode kategori harus menggunakan 3 huruf kapital, contoh: SPK.',
            'code.size' => 'Kode kategori harus terdiri dari 3 huruf.',
            'code.unique' => 'Kode kategori sudah digunakan.',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Mengarahkan detail kategori kembali ke daftar karena data ringkas tersedia di tabel.
     */
    public function show(Category $category)
    {
        return redirect()->route('categories.index');
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui kategori yang dipilih.
     */
    public function update(Request $request, Category $category)
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/', Rule::unique('categories', 'code')->ignore($category)],
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category)],
            'description' => ['nullable', 'string'],
        ], [
            'code.regex' => 'Kode kategori harus menggunakan 3 huruf kapital, contoh: SPK.',
            'code.size' => 'Kode kategori harus terdiri dari 3 huruf.',
            'code.unique' => 'Kode kategori sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori jika tidak ada produk yang masih memiliki stok.
     */
    public function destroy(Category $category)
    {
        if ($category->products()->where('stock', '>', 0)->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada produk yang memiliki stok.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
