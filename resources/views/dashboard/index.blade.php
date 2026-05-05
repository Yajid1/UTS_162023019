@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    /* Dashboard Styles */
    .dashboard-container {
        padding: 2rem 1rem;
        background: var(--light);
        min-height: calc(100vh - 80px);
    }

    .dashboard-header {
        margin-bottom: 3rem;
        animation: slideDown 0.5s ease-out;
    }

    .welcome-text {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .welcome-subtitle {
        font-size: 1rem;
        color: var(--gray);
    }

    /* Category Filter */
    .category-filter {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }

    .category-btn {
        padding: 0.5rem 1.5rem;
        border: 2px solid var(--border);
        background: white;
        color: var(--dark);
        border-radius: 50px;
        cursor: pointer;
        font-weight: 500;
        white-space: nowrap;
        transition: all 0.3s ease;
    }

    .category-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .category-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    /* Product Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border);
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        border-color: var(--primary);
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-body {
        padding: 1.5rem;
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.5rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-description {
        font-size: 0.875rem;
        color: var(--gray);
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
    }

    .product-stock {
        font-size: 0.875rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        background: var(--light);
        color: var(--dark);
    }

    .product-stock.low {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger);
    }

    .product-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .category-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .btn-add-cart {
        width: 100%;
        padding: 0.75rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
        transform: scale(1.02);
    }

    .btn-add-cart:disabled {
        background: var(--gray);
        cursor: not-allowed;
        transform: none;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--gray);
        margin-bottom: 1rem;
    }

    .empty-text {
        color: var(--gray);
        font-size: 1.1rem;
    }

    /* Pagination */
    .pagination-custom {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 3rem;
    }

    .pagination-custom a,
    .pagination-custom span {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: white;
        color: var(--dark);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .pagination-custom a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .pagination-custom .active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .pagination-custom .disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
        }

        .welcome-text {
            font-size: 1.5rem;
        }

        .category-filter {
            margin-bottom: 1.5rem;
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="dashboard-container">
    <div class="container-fluid">
        {{-- Dashboard Header --}}
        <div class="dashboard-header">
            <h1 class="welcome-text">
                <i class="bi bi-bag-heart-fill" style="color: var(--primary-light); margin-right: 0.5rem;"></i>
                Selamat Datang, {{ auth()->user()->name }}! 👋
            </h1>
            <p class="welcome-subtitle">Jelajahi produk-produk terbaik kami dan temukan apa yang Anda cari</p>
        </div>

        {{-- Category Filter --}}
        <div class="category-filter">
            <a href="{{ route('dashboard') }}" class="category-btn {{ !isset($selectedCategory) ? 'active' : '' }}">
                <i class="bi bi-grid-3x2 me-2"></i>Semua Produk
            </a>
            @foreach($categories as $category)
                <a href="{{ route('dashboard.category', $category->id) }}" 
                   class="category-btn {{ isset($selectedCategory) && $selectedCategory->id === $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Products Grid --}}
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        {{-- Product Image --}}
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-image"></i>
                            @endif
                        </div>

                        {{-- Product Body --}}
                        <div class="product-body">
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <p class="product-description">{{ $product->description }}</p>

                            {{-- Categories --}}
                            @if($product->categories->count() > 0)
                                <div class="product-categories">
                                    @foreach($product->categories->take(2) as $cat)
                                        <span class="category-badge">{{ $cat->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Price & Stock Info --}}
                            <div class="product-info">
                                <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="product-stock {{ $product->stock < 5 ? 'low' : '' }}">
                                    Stok: {{ $product->stock }}
                                </span>
                            </div>

                            {{-- Add to Cart Button --}}
                            <button class="btn-add-cart" {{ $product->stock == 0 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus me-2"></i>
                                {{ $product->stock == 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h3 class="empty-text">Tidak ada produk yang ditemukan</h3>
                <p class="welcome-subtitle mt-2">Coba kategori lain atau kembali ke semua produk</p>
            </div>
        @endif
    </div>
</div>

<script>
    // Handle add to cart button click
    document.querySelectorAll('.btn-add-cart:not(:disabled)').forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Fitur keranjang akan segera hadir!');
        });
    });
</script>
@endsection
