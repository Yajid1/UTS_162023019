{{-- Halaman Keranjang Belanja --}}
@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="content-wrapper">
    <div class="container">

        {{-- Header --}}
        <div class="page-header fade-in">
            <h1 class="page-title"><i class="bi bi-cart3 me-2" style="color: var(--primary);"></i>Keranjang Belanja</h1>
            <p class="page-subtitle">Kelola produk yang ingin Anda beli</p>
        </div>

        {{-- Pesan Sukses --}}
        @if(session('success'))
        <div class="alert alert-success-custom alert-custom mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(count($cart) > 0)
        <div class="row g-4">
            {{-- Tabel Keranjang --}}
            <div class="col-lg-8">
                <div class="card-custom fade-in" style="border-radius: 16px;">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Produk</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            {{-- Gambar Produk --}}
                                            <div style="width: 60px; height: 60px; border-radius: 10px; overflow: hidden; flex-shrink: 0; background: #f1f5f9;">
                                                @if($item['image'])
                                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center h-100">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ $item['name'] }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center" style="font-weight: 600;">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark fw-bold" style="font-size: 0.85rem; padding: 0.4rem 0.75rem; border-radius: 8px;">
                                            {{ $item['quantity'] }}
                                        </span>
                                    </td>
                                    <td class="text-center" style="font-weight: 700; color: var(--primary);">
                                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-custom btn-sm" style="padding: 0.35rem 0.7rem;">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Belanja --}}
            <div class="col-lg-4">
                <div class="card-custom fade-in" style="border-radius: 16px; position: sticky; top: 100px;">
                    <div class="card-body-custom" style="padding: 1.5rem;">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-receipt me-1" style="color: var(--primary);"></i>
                            Ringkasan Belanja
                        </h5>

                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                            <span style="color: var(--gray);">Total Item</span>
                            <span class="fw-bold">{{ array_sum(array_column($cart, 'quantity')) }} produk</span>
                        </div>

                        <hr style="border-color: var(--border);">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold" style="font-size: 1rem;">Total Harga</span>
                            <span class="fw-bold" style="font-size: 1.25rem; color: var(--primary);">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <button class="btn btn-success-custom w-100 py-2" style="font-size: 0.95rem;" disabled>
                            <i class="bi bi-credit-card me-1"></i>Checkout (Coming Soon)
                        </button>

                        <a href="{{ route('home') }}" class="btn w-100 mt-2" style="background: rgba(99, 102, 241, 0.08); color: var(--primary); font-weight: 600; border-radius: 10px; font-size: 0.9rem;">
                            <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @else
        {{-- Empty State --}}
        <div class="empty-state fade-in">
            <i class="bi bi-cart-x d-block"></i>
            <h5>Keranjang Masih Kosong</h5>
            <p class="mb-3">Anda belum menambahkan produk ke keranjang.</p>
            <a href="{{ route('home') }}" class="btn btn-primary-custom">
                <i class="bi bi-bag me-1"></i>Mulai Belanja
            </a>
        </div>
        @endif

    </div>
</div>
@endsection
