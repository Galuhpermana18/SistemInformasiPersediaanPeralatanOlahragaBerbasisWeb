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
        // Mengambil kategori beserta jumlah produk pada setiap kategori.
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
        // Mengubah kode kategori menjadi huruf kapital sebelum divalidasi.
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);

        // Validasi input kategori agar kode dan nama tidak kosong serta tidak duplikat.
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/', 'unique:categories,code'],
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [
            'code.regex' => 'Kode kategori harus menggunakan 3 huruf kapital, contoh: SPK.',
            'code.size' => 'Kode kategori harus terdiri dari 3 huruf.',
            'code.unique' => 'Kode kategori sudah digunakan.',
        ]);

        // Menyimpan kategori baru setelah lolos validasi.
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
        // Mengubah kode kategori menjadi huruf kapital sebelum update.
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);

        // Validasi update kategori, tetapi mengabaikan kategori yang sedang diedit.
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/', Rule::unique('categories', 'code')->ignore($category)],
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category)],
            'description' => ['nullable', 'string'],
        ], [
            'code.regex' => 'Kode kategori harus menggunakan 3 huruf kapital, contoh: SPK.',
            'code.size' => 'Kode kategori harus terdiri dari 3 huruf.',
            'code.unique' => 'Kode kategori sudah digunakan.',
        ]);

        // Memperbarui data kategori setelah validasi berhasil.
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori jika tidak ada produk yang masih memiliki stok.
     */
    public function destroy(Category $category)
    {
        // Logic hapus kategori: kategori tidak boleh dihapus jika masih ada produk yang stoknya tersedia.
        if ($category->products()->where('stock', '>', 0)->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada produk yang memiliki stok.');
        }

        // Kategori boleh dihapus jika tidak ada produk dengan stok tersedia.
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
