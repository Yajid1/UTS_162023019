{{-- Halaman Admin - Tambah Produk Baru --}}
@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="content-wrapper">
    <div class="container" style="max-width: 800px;">

        {{-- Header --}}
        <div class="page-header fade-in">
            <a href="{{ route('admin.products.index') }}" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.3rem; margin-bottom: 0.75rem;">
                <i class="bi bi-arrow-left"></i>Kembali ke Daftar Produk
            </a>
            <h1 class="page-title"><i class="bi bi-plus-circle me-2" style="color: var(--primary);"></i>Tambah Produk Baru</h1>
            <p class="page-subtitle">Isi formulir di bawah untuk menambahkan produk baru</p>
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

        {{-- Form Tambah Produk --}}
        <div class="card-custom fade-in" style="border-radius: 16px;">
            <div class="card-body-custom" style="padding: 2rem;">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama Produk --}}
                    <div class="mb-3">
                        <label for="name" class="form-label-custom">
                            <i class="bi bi-tag me-1"></i>Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               class="form-control form-control-custom"
                               placeholder="Contoh: Laptop Gaming ASUS ROG"
                               value="{{ old('name') }}" required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label-custom">
                            <i class="bi bi-text-paragraph me-1"></i>Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control form-control-custom"
                                  placeholder="Jelaskan detail produk..."
                                  required>{{ old('description') }}</textarea>
                    </div>

                    <div class="row g-3">
                        {{-- Harga --}}
                        <div class="col-md-6">
                            <label for="price" class="form-label-custom">
                                <i class="bi bi-currency-dollar me-1"></i>Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="price" id="price"
                                   class="form-control form-control-custom"
                                   placeholder="Contoh: 15000000"
                                   value="{{ old('price') }}" min="0" step="0.01" required>
                        </div>

                        {{-- Stok --}}
                        <div class="col-md-6">
                            <label for="stock" class="form-label-custom">
                                <i class="bi bi-archive me-1"></i>Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="stock" id="stock"
                                   class="form-control form-control-custom"
                                   placeholder="Contoh: 50"
                                   value="{{ old('stock') }}" min="0" required>
                        </div>
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-3 mt-3">
                        <label for="image" class="form-label-custom">
                            <i class="bi bi-image me-1"></i>Gambar Produk
                        </label>
                        <input type="file" name="image" id="image"
                               class="form-control form-control-custom"
                               accept="image/*">
                        <div style="font-size: 0.78rem; color: var(--gray); margin-top: 0.35rem;">
                            Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.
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
                                               {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="category_{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @if($categories->isEmpty())
                        <div style="font-size: 0.82rem; color: var(--danger); margin-top: 0.35rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>Belum ada kategori. Silakan tambahkan kategori terlebih dahulu.
                        </div>
                        @endif
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-lg me-1"></i>Simpan Produk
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
