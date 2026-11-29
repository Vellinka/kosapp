@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-5 col-lg-4">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 52px; height: 52px; background-color: #e8f3ea; color: #1b4d24;">
                    <i class="bi bi-key-fill fs-4"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Lupa Password</h4>
                <p class="text-muted small mb-0">Masukkan email Google akun Anda untuk menerima link reset password</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success small rounded-3 py-2">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3 py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Email Google Terdaftar</label>
                    <input type="email" name="email" class="form-control rounded-3 py-2" value="{{ old('email') }}" placeholder="user@gmail.com" required autofocus>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Kirim Link ke Email
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="small fw-semibold text-decoration-none" style="color: #1b4d24;">
                    &larr; Kembali ke halaman Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection