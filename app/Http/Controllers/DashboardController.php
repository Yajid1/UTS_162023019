<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard user
     */
    public function index()
    {
        // Ambil semua produk dengan kategorinya
        $products = Product::with('categories')->paginate(9);
        
        // Ambil semua kategori
        $categories = Category::all();
        
        return view('dashboard.index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Filter produk berdasarkan kategori
     */
    public function filterByCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        
        // Ambil produk dari kategori tertentu
        $products = $category->products()->paginate(9);
        $categories = Category::all();
        
        return view('dashboard.index', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $category,
        ]);
    }
}
