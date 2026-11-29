@extends('layouts.app')

@section('content')
@php
    $defaultKostImage = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800';
    $pageBgImage = asset('images/bg-kos.jpeg');
@endphp

<style>
    body {
        background: linear-gradient(rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0.45)),
                    url('{{ $pageBgImage }}') center/cover no-repeat fixed !important;
        min-height: 100vh;
    }
    .navbar {
        background-color: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: blur(8px);
    }
</style>

<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1">Pilih Daerah & Properti Kos</h3>
    <p class="text-muted small mb-3">Pilih daerah terlebih dahulu untuk melihat daftar kos dan jumlah kamar tersedia</p>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('home') }}"
           class="btn btn-sm rounded-pill px-3 fw-semibold {{ !$selectedArea ? 'btn-kos-solid' : 'btn-outline-secondary bg-white' }}">
            Semua Daerah
        </a>
        @foreach ($areas as $area)
            <a href="{{ route('home', ['area' => $area]) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold {{ $selectedArea === $area ? 'btn-kos-solid' : 'btn-outline-secondary bg-white' }}">
                <i class="bi bi-geo-alt-fill me-1"></i>{{ $area }}
            </a>
        @endforeach
    </div>
</div>

<div class="row g-4">
    @forelse ($kosts as $kost)
        @php
            $kostImg = $defaultKostImage;
            if (filled($kost->image)) {
                if (\Illuminate\Support\Str::startsWith($kost->image, ['http://', 'https://'])) {
                    $kostImg = $kost->image;
                } else {
                    $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $kost->image), '/');
                    $kostImg = asset('storage/' . $cleanPath);
                }
            }
            $areaInfo = \App\Http\Controllers\RoomController::splitArea($kost->area);
        @endphp

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('kost.show', $kost->slug) }}" class="text-decoration-none text-dark">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden">
                    <div class="position-relative">
                        <img src="{{ $kostImg }}"
                             class="card-img-top"
                             alt="{{ $kost->name }}"
                             style="height: 210px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ $defaultKostImage }}';">
                        <span class="badge position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill"
                              style="background-color: rgba(27, 77, 36, 0.92);">
                            <i class="bi bi-geo-alt me-1"></i>{{ $areaInfo['sublocation'] }}
                        </span>
                    </div>

                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">"{{ $kost->name }}"</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($kost->address, 70) }}</p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold text-wrap text-start"
                                  style="background-color: #e8f3ea; color: #1b4d24; max-width: 75%;">
                                "{{ $kost->name }}" tersedia {{ $kost->available_rooms_count }} kamar
                            </span>
                            <span class="fw-semibold small flex-shrink-0" style="color: #1b4d24;">
                                Masuk &rarr;
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="bg-white rounded-4 p-5 text-center shadow-sm">
                <p class="text-muted mb-0">Belum ada kos di daerah ini.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection