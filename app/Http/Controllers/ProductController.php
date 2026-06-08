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
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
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

        $category = Category::findOrFail($validated['category_id']);
        $code = $this->buildProductCode($category, $validated['product_number']);

        if ($message = $this->validateSubmittedCode($request, $category)) {
            return back()->withInput()->with('error', $message);
        }

        if ($this->productCodeExists($category->id, $validated['product_number'], $code)) {
            return back()->withInput()->with('error', "Kode produk {$code} sudah terdaftar.");
        }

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
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui produk yang dipilih.
     */
    public function update(Request $request, Product $product)
    {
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

        $category = Category::findOrFail($validated['category_id']);
        $code = $this->buildProductCode($category, $validated['product_number']);

        if ($message = $this->validateSubmittedCode($request, $category)) {
            return back()->withInput()->with('error', $message);
        }

        if ($this->productCodeExists($category->id, $validated['product_number'], $code, $product->id)) {
            return back()->withInput()->with('error', "Kode produk {$code} sudah terdaftar.");
        }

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
        if ($product->stock > 0) {
            return back()->with('error', 'Produk tidak bisa dihapus karena stok masih tersedia. Kosongkan stok terlebih dahulu.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Membentuk kode produk dari kode kategori dan nomor produk.
     */
    private function buildProductCode(Category $category, string $productNumber): string
    {
        return "{$category->code}-{$productNumber}";
    }

    /**
     * Memastikan kode produk manual, jika ada dari request lama, sesuai dengan kategori yang dipilih.
     */
    private function validateSubmittedCode(Request $request, Category $category): ?string
    {
        if (! $request->filled('code')) {
            return null;
        }

        $submittedCode = $request->input('code');
        $submittedPrefix = explode('-', $submittedCode)[0] ?? '';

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
        return Product::where(function ($query) use ($categoryId, $productNumber, $code) {
                $query->where('code', $code)
                    ->orWhere(function ($query) use ($categoryId, $productNumber) {
                        $query->where('category_id', $categoryId)
                            ->where('product_number', $productNumber);
                    });
            })
            ->when($ignoredProductId, fn ($query) => $query->where('id', '!=', $ignoredProductId))
            ->exists();
    }
}
