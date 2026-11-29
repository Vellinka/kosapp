@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-5 col-lg-4">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">Buat Password Baru</h4>
                <p class="text-muted small mb-0">Silakan masukkan password baru untuk akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3 py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" class="form-control rounded-3 py-2" value="{{ $email ?? old('email') }}" required readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password Baru</label>
                    <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="Minimal 6 karakter" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control rounded-3 py-2" placeholder="Ulangi password baru" required>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection