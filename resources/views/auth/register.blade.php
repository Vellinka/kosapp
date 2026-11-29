@extends('layouts.app')

@section('content')
@php
    $pageBgImage = file_exists(public_path('images/bg-kos.jpeg'))
        ? asset('images/bg-kos.jpeg')
        : 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80';
@endphp

<style>
    body {
        background: linear-gradient(rgba(16, 48, 24, 0.45), rgba(240, 253, 244, 0.65)),
                    url('{{ $pageBgImage }}') center/cover no-repeat fixed !important;
        min-height: 100vh;
    }
    .navbar {
        background-color: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: blur(8px);
    }
    .btn-google-oauth {
        transition: all 0.2s ease;
    }
    .btn-google-oauth:hover {
        background-color: #f8fafc !important;
        border-color: #1b4d24 !important;
        color: #1b4d24 !important;
    }
    .password-toggle-btn {
        border-color: #dee2e6;
        background-color: #ffffff;
        color: #6c757d;
    }
    .password-toggle-btn:hover {
        background-color: #f8f9fa;
        color: #1b4d24;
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
                    <div class="input-group">
                        <input type="password"
                               id="register_password"
                               name="password"
                               class="form-control py-2 border-end-0"
                               style="border-top-left-radius: 0.5rem; border-bottom-left-radius: 0.5rem;"
                               placeholder="Minimal 8 karakter"
                               required>
                        <button class="btn password-toggle-btn border-start-0 px-3"
                                type="button"
                                onclick="togglePassword('register_password', this)"
                                style="border-top-right-radius: 0.5rem; border-bottom-right-radius: 0.5rem;"
                                aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password"
                               id="register_password_confirmation"
                               name="password_confirmation"
                               class="form-control py-2 border-end-0"
                               style="border-top-left-radius: 0.5rem; border-bottom-left-radius: 0.5rem;"
                               placeholder="Ulangi password"
                               required>
                        <button class="btn password-toggle-btn border-start-0 px-3"
                                type="button"
                                onclick="togglePassword('register_password_confirmation', this)"
                                style="border-top-right-radius: 0.5rem; border-bottom-right-radius: 0.5rem;"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0 fw-semibold">
                    Daftar Sekarang
                </button>
            </form>

            <div class="d-flex align-items-center my-3">
                <hr class="flex-grow-1 my-0">
                <span class="px-2 text-muted small">atau</span>
                <hr class="flex-grow-1 my-0">
            </div>

            <a href="{{ route('google.login') }}"
               class="btn btn-outline-secondary bg-white text-dark w-100 py-2 px-3 rounded-3 fw-semibold small d-flex align-items-center justify-content-center gap-2 text-nowrap btn-google-oauth">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="18" height="18" class="flex-shrink-0">
                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                    <path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                </svg>
                <span>Daftar dengan Akun Google</span>
            </a>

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

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endsection