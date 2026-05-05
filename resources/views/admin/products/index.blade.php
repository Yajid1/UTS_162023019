{{-- Halaman Admin - Daftar Produk --}}
@extends('layouts.app')

@section('title', 'Admin - Kelola Produk')

@section('content')
<div class="content-wrapper">
    <div class="container">

        {{-- Header --}}
        <div class="page-header d-flex justify-content-between align-items-center fade-in">
            <div>
                <h1 class="page-title"><i class="bi bi-box-seam me-2" style="color: var(--primary);"></i>Kelola Produk</h1>
                <p class="page-subtitle">Dashboard Admin — Kelola semua produk toko</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>

        {{-- Pesan Sukses --}}
        @if(session('success'))
        <div class="alert alert-success-custom alert-custom mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Statistik Ringkas --}}
        <div class="row g-3 mb-4 fade-in">
            <div class="col-md-4">
                <div class="card-custom" style="border-left: 4px solid var(--primary);">
                    <div class="card-body-custom d-flex align-items-center gap-3">
                        <div style="width: 48px; height: 48px; background: rgba(99, 102, 241, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-box-seam" style="font-size: 1.3rem; color: var(--primary);"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Produk</div>
                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--dark);">{{ $products->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom" style="border-left: 4px solid var(--success);">
                    <div class="card-body-custom d-flex align-items-center gap-3">
                        <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-check2-circle" style="font-size: 1.3rem; color: var(--success);"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Stok Tersedia</div>
                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--dark);">{{ $products->where('stock', '>', 0)->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom" style="border-left: 4px solid var(--danger);">
                    <div class="card-body-custom d-flex align-items-center gap-3">
                        <div style="width: 48px; height: 48px; background: rgba(239, 68, 68, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-exclamation-triangle" style="font-size: 1.3rem; color: var(--danger);"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Stok Habis</div>
                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--dark);">{{ $products->where('stock', 0)->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Produk --}}
        @if($products->count() > 0)
        <div class="card-custom fade-in" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 8%;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                        <tr>
                            <td class="fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: #f1f5f9;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $product->name }}</span>
                                <div style="font-size: 0.78rem; color: var(--gray); margin-top: 2px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $product->description }}
                                </div>
                            </td>
                            <td>
                                @foreach($product->categories as $category)
                                    <span class="category-badge">{{ $category->name }}</span>
                                @endforeach
                            </td>
                            <td class="text-center fw-bold" style="color: var(--primary);">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($product->stock > 0)
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #059669; font-weight: 600; padding: 0.35rem 0.65rem; border-radius: 8px;">
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; font-weight: 600; padding: 0.35rem 0.65rem; border-radius: 8px;">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning-custom btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-custom btn-sm" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        {{-- Empty State --}}
        <div class="empty-state fade-in">
            <i class="bi bi-box-seam d-block"></i>
            <h5>Belum Ada Produk</h5>
            <p class="mb-3">Mulai tambahkan produk pertama Anda.</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk Pertama
            </a>
        </div>
        @endif

    </div>
</div>
@endsection
