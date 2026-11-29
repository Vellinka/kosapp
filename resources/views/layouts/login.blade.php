@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-5 col-lg-4">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 52px; height: 52px; background-color: #e8f3ea; color: #1b4d24;">
                    <i class="bi bi-house-door-fill fs-4"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
                <p class="text-muted small mb-0">Masuk ke akun KosApp Anda</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" class="form-control rounded-3 py-2" value="{{ old('email') }}" placeholder="admin@gmail.com" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Masuk Sekarang
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Belum punya akun penghuni? 
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: #1b4d24;">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection