@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6 col-lg-5">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">Daftar Akun Penghuni</h4>
                <p class="text-muted small mb-0">Buat akun untuk mulai mengajukan sewa kamar kos</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control rounded-3 py-2" value="{{ old('name') }}" placeholder="Contoh: Arvel Firaz" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" class="form-control rounded-3 py-2" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control rounded-3 py-2" value="{{ old('phone') }}" placeholder="081234567890" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control rounded-3 py-2" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Daftar Akun
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #1b4d24;">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection