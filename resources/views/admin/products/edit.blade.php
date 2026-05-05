{{-- Halaman Admin - Edit Produk --}}
@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="content-wrapper">
    <div class="container" style="max-width: 800px;">

        {{-- Header --}}
        <div class="page-header fade-in">
            <a href="{{ route('admin.products.index') }}" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.3rem; margin-bottom: 0.75rem;">
                <i class="bi bi-arrow-left"></i>Kembali ke Daftar Produk
            </a>
            <h1 class="page-title"><i class="bi bi-pencil-square me-2" style="color: var(--accent);"></i>Edit Produk</h1>
            <p class="page-subtitle">Perbarui informasi produk "{{ $product->name }}"</p>
        </div>

        {{-- Pesan Error --}}
        @if($errors->any())
        <div class="alert alert-danger-custom alert-custom mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Form Edit Produk --}}
        <div class="card-custom fade-in" style="border-radius: 16px;">
            <div class="card-body-custom" style="padding: 2rem;">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Produk --}}
                    <div class="mb-3">
                        <label for="name" class="form-label-custom">
                            <i class="bi bi-tag me-1"></i>Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               class="form-control form-control-custom"
                               value="{{ old('name', $product->name) }}" required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label-custom">
                            <i class="bi bi-text-paragraph me-1"></i>Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control form-control-custom"
                                  required>{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="row g-3">
                        {{-- Harga --}}
                        <div class="col-md-6">
                            <label for="price" class="form-label-custom">
                                <i class="bi bi-currency-dollar me-1"></i>Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="price" id="price"
                                   class="form-control form-control-custom"
                                   value="{{ old('price', $product->price) }}" min="0" step="0.01" required>
                        </div>

                        {{-- Stok --}}
                        <div class="col-md-6">
                            <label for="stock" class="form-label-custom">
                                <i class="bi bi-archive me-1"></i>Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="stock" id="stock"
                                   class="form-control form-control-custom"
                                   value="{{ old('stock', $product->stock) }}" min="0" required>
                        </div>
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-3 mt-3">
                        <label for="image" class="form-label-custom">
                            <i class="bi bi-image me-1"></i>Gambar Produk
                        </label>

                        {{-- Preview gambar saat ini --}}
                        @if($product->image)
                        <div class="mb-2" style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 80px; height: 80px; border-radius: 10px; overflow: hidden; border: 2px solid var(--border);">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div style="font-size: 0.82rem; color: var(--gray);">
                                <i class="bi bi-info-circle me-1"></i>Gambar saat ini. Upload gambar baru untuk mengganti.
                            </div>
                        </div>
                        @endif

                        <input type="file" name="image" id="image"
                               class="form-control form-control-custom"
                               accept="image/*">
                        <div style="font-size: 0.78rem; color: var(--gray); margin-top: 0.35rem;">
                            Biarkan kosong jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF. Maks 2MB.
                        </div>
                    </div>

                    {{-- Kategori (Checkbox) --}}
                    <div class="mb-4">
                        <label class="form-label-custom">
                            <i class="bi bi-bookmark me-1"></i>Kategori <span class="text-danger">*</span>
                        </label>
                        <div style="background: #f8fafc; border: 2px solid var(--border); border-radius: 10px; padding: 1rem;">
                            <div class="row g-2">
                                @foreach($categories as $category)
                                <div class="col-md-4 col-6">
                                    <div class="form-check form-check-custom">
                                        <input type="checkbox" name="categories[]"
                                               value="{{ $category->id }}"
                                               id="category_{{ $category->id }}"
                                               class="form-check-input"
                                               {{ in_array($category->id, old('categories', $selectedCategories)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="category_{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning-custom">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Produk
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn" style="background: #f1f5f9; color: var(--dark-3); font-weight: 600; border-radius: 10px;">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
