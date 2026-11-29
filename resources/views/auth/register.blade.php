@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(rgba(255, 255, 255, 0.25), rgba(255, 255, 255, 0.35)),
                    url('{{ asset('images/bg-kos.jpeg') }}') center/cover no-repeat fixed !important;
        min-height: 100vh;
    }
    .navbar {
        background-color: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: blur(8px);
    }
</style>

<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-lg border-0">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark mb-1">Daftar Akun Penghuni</h3>
                <p class="text-muted small mb-0">Buat akun untuk mulai mengajukan sewa kamar kos</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           class="form-control rounded-3 py-2"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control rounded-3 py-2"
                           value="{{ old('email') }}"
                           placeholder="user@gmail.com"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                    <input type="tel"
                           name="phone"
                           class="form-control rounded-3 py-2"
                           value="{{ old('phone') }}"
                           placeholder="Contoh: 081234567890"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control rounded-3 py-2"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control rounded-3 py-2"
                           placeholder="Ulangi password"
                           required>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #1b4d24;">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection