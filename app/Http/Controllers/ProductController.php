<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk beserta kategori dan stok akhir.
     */
    public function index()
    {
        // Mengambil semua produk beserta kategori untuk ditampilkan di tabel produk.
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        // Mengambil kategori untuk dropdown pada form tambah produk.
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        // Validasi input form produk sebelum data disimpan.
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'code' => ['nullable', 'regex:/^[A-Z]{3}-\d{3}$/'],
            'product_number' => ['required', 'regex:/^\d{3}$/'],
            'name' => ['required', 'string', 'max:150'],
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'code.regex' => 'Format kode produk harus menggunakan format XXX-000, contoh: SPK-001.',
            'product_number.regex' => 'Format kode produk harus menggunakan format XXX-000, contoh: SPK-001.',
        ]);

        // Mengambil kategori yang dipilih agar kode kategori dapat digunakan.
        $category = Category::findOrFail($validated['category_id']);

        // Logic membuat kode produk otomatis, contoh SPK + 001 menjadi SPK-001.
        $code = $this->buildProductCode($category, $validated['product_number']);

        // Logic pengaman jika masih ada request kode manual yang tidak sesuai kategori.
        if ($message = $this->validateSubmittedCode($request, $category)) {
            return back()->withInput()->with('error', $message);
        }

        // Logic cek duplikasi kode produk agar kode yang sama tidak tersimpan dua kali.
        if ($this->productCodeExists($category->id, $validated['product_number'], $code)) {
            return back()->withInput()->with('error', "Kode produk {$code} sudah terdaftar.");
        }

        // Menyimpan produk baru dengan kode produk hasil generate otomatis.
        Product::create([
            'category_id' => $category->id,
            'code' => $code,
            'product_number' => $validated['product_number'],
            'name' => $validated['name'],
            'stock' => $validated['stock'],
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Mengarahkan detail produk kembali ke daftar produk.
     */
    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        // Mengambil kategori untuk dropdown pada form edit produk.
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui produk yang dipilih.
     */
    public function update(Request $request, Product $product)
    {
        // Validasi input form edit produk sebelum update data.
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'code' => ['nullable', 'regex:/^[A-Z]{3}-\d{3}$/'],
            'product_number' => ['required', 'regex:/^\d{3}$/'],
            'name' => ['required', 'string', 'max:150'],
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'code.regex' => 'Format kode produk harus menggunakan format XXX-000, contoh: SPK-001.',
            'product_number.regex' => 'Format kode produk harus menggunakan format XXX-000, contoh: SPK-001.',
        ]);

        // Mengambil kategori terbaru yang dipilih user.
        $category = Category::findOrFail($validated['category_id']);

        // Logic membuat ulang kode produk berdasarkan kategori dan nomor produk.
        $code = $this->buildProductCode($category, $validated['product_number']);

        // Logic pengaman jika request kode manual tidak cocok dengan kategori.
        if ($message = $this->validateSubmittedCode($request, $category)) {
            return back()->withInput()->with('error', $message);
        }

        // Logic cek duplikasi, tetapi mengabaikan produk yang sedang diedit.
        if ($this->productCodeExists($category->id, $validated['product_number'], $code, $product->id)) {
            return back()->withInput()->with('error', "Kode produk {$code} sudah terdaftar.");
        }

        // Memperbarui data produk dengan hasil validasi dan kode otomatis.
        $product->update([
            'category_id' => $category->id,
            'code' => $code,
            'product_number' => $validated['product_number'],
            'name' => $validated['name'],
            'stock' => $validated['stock'],
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk hanya jika stok akhirnya sudah kosong.
     */
    public function destroy(Product $product)
    {
        // Logic hapus produk: produk tidak boleh dihapus jika stok masih tersedia.
        if ($product->stock > 0) {
            return back()->with('error', 'Produk tidak bisa dihapus karena stok masih tersedia. Kosongkan stok terlebih dahulu.');
        }

        // Produk boleh dihapus jika stoknya sudah 0.
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Membentuk kode produk dari kode kategori dan nomor produk.
     */
    private function buildProductCode(Category $category, string $productNumber): string
    {
        // Menggabungkan kode kategori dan nomor produk menjadi format XXX-000.
        return "{$category->code}-{$productNumber}";
    }

    /**
     * Memastikan kode produk manual, jika ada dari request lama, sesuai dengan kategori yang dipilih.
     */
    private function validateSubmittedCode(Request $request, Category $category): ?string
    {
        // Jika tidak ada input code manual, proses validasi ini dilewati.
        if (! $request->filled('code')) {
            return null;
        }

        // Mengambil prefix kode produk, contoh SPK dari SPK-001.
        $submittedCode = $request->input('code');
        $submittedPrefix = explode('-', $submittedCode)[0] ?? '';

        // Prefix kode produk harus sama dengan kode kategori yang dipilih.
        if ($submittedPrefix !== $category->code) {
            return "Kode produk {$submittedPrefix} hanya dapat digunakan untuk kategori {$category->name}.";
        }

        return null;
    }

    /**
     * Mengecek duplikasi kombinasi kode kategori dan nomor produk.
     */
    private function productCodeExists(int $categoryId, string $productNumber, string $code, ?int $ignoredProductId = null): bool
    {
        // Mengecek apakah kode produk atau kombinasi kategori + nomor produk sudah ada.
        return Product::where(function ($query) use ($categoryId, $productNumber, $code) {
                $query->where('code', $code)
                    ->orWhere(function ($query) use ($categoryId, $productNumber) {
                        $query->where('category_id', $categoryId)
                            ->where('product_number', $productNumber);
                    });
            })
            // Saat edit, produk yang sedang diedit tidak dihitung sebagai duplikat.
            ->when($ignoredProductId, fn ($query) => $query->where('id', '!=', $ignoredProductId))
            ->exists();
    }
}
