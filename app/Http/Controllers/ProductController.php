<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

// Controller untuk mengelola produk (CRUD) - khusus admin
class ProductController extends Controller
{
    /**
     * Tampilkan daftar semua produk.
     */
    public function index()
    {
        // Ambil semua produk beserta kategorinya, urutkan terbaru
        $products = Product::with('categories')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Tampilkan form tambah produk baru.
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown form
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Simpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input produk
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'categories'  => 'required|array|min:1',
            'categories.*'=> 'exists:categories,id',
        ]);

        // Data produk yang akan disimpan
        $data = $request->only(['name', 'description', 'price', 'stock']);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Buat produk baru
        $product = Product::create($data);

        // Simpan relasi kategori (many-to-many)
        $product->categories()->sync($request->categories);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        // Ambil semua kategori dan kategori produk saat ini
        $categories = Category::all();
        $productCategories = $product->categories()->pluck('id')->toArray();
        return view('admin.products.edit', compact('product', 'categories', 'productCategories'));
    }

    /**
     * Update produk di database.
     */
    public function update(Request $request, Product $product)
    {
        // Validasi input produk
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'categories'  => 'required|array|min:1',
            'categories.*'=> 'exists:categories,id',
        ]);

        // Data produk yang akan diupdate
        $data = $request->only(['name', 'description', 'price', 'stock']);

        // Upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Update produk
        $product->update($data);

        // Sinkronkan relasi kategori
        $product->categories()->sync($request->categories);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk dari database.
     */
    public function destroy(Product $product)
    {
        // Hapus gambar jika ada
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus relasi kategori dan produk
        $product->categories()->detach();
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}
