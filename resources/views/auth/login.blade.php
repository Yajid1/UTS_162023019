{{-- Halaman Login --}}
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card fade-in">
        {{-- Logo --}}
        <div class="text-center mb-3">
            <i class="bi bi-bag-heart-fill" style="font-size: 2.5rem; color: var(--primary-light);"></i>
        </div>

        <h1 class="auth-title">Selamat Datang!</h1>
        <p class="auth-subtitle">Masuk ke akun Anda untuk melanjutkan belanja</p>

        {{-- Pesan Error --}}
        @if($errors->any())
        <div class="alert alert-danger-custom alert-custom mb-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Input Email --}}
            <div class="mb-3">
                <label for="email" class="form-label-custom">
                    <i class="bi bi-envelope me-1"></i>Email
                </label>
                <input type="email" name="email" id="email"
                       class="form-control form-control-custom"
                       placeholder="nama@email.com"
                       value="{{ old('email') }}" required autofocus>
            </div>

            {{-- Input Password --}}
            <div class="mb-3">
                <label for="password" class="form-label-custom">
                    <i class="bi bi-lock me-1"></i>Password
                </label>
                <input type="password" name="password" id="password"
                       class="form-control form-control-custom"
                       placeholder="Masukkan password" required>
            </div>

            {{-- Remember Me --}}
            <div class="form-check mb-4">
                <input type="checkbox" name="remember" id="remember" class="form-check-input" style="border-color: rgba(255,255,255,0.2);">
                <label class="form-check-label" for="remember" style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">
                    Ingat saya
                </label>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn btn-primary-custom w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
            </button>
        </form>

        {{-- Link ke Register --}}
        {{-- <div class="auth-footer">
            Belum punya akun?
            <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
        </div> --}}

        {{-- Info Demo --}}
        <div class="mt-3 p-3" style="background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
            <p class="mb-1" style="color: rgba(255,255,255,0.5); font-size: 0.75rem; font-weight: 600;">
                <i class="bi bi-info-circle me-1"></i>AKUN DEMO
            </p>
            <p class="mb-0" style="color: rgba(255,255,255,0.4); font-size: 0.75rem;">
                Admin: admin@example.com / password<br>
                User: user@example.com / password
            </p>
        </div>
    </div>
</div>
@endsection
