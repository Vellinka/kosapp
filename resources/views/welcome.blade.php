@extends('layouts.app')

@section('content')
@php
    $defaultKostImage = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800';
    $pageBgImage = file_exists(public_path('images/bg-kos.jpeg'))
        ? asset('images/bg-kos.jpeg')
        : 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80';
@endphp

<style>
    body {
        background: linear-gradient(135deg, rgba(16, 48, 24, 0.72) 0%, rgba(27, 77, 36, 0.58) 50%, rgba(240, 253, 244, 0.88) 100%),
                    url('{{ $pageBgImage }}') center/cover no-repeat fixed !important;
        min-height: 100vh;
    }

    .navbar {
        background-color: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
    }

    .hero-glass-banner {
        background: linear-gradient(125deg, rgba(20, 62, 29, 0.90) 0%, rgba(27, 77, 36, 0.82) 100%);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 22px;
        padding: 2.25rem 2rem;
        color: #ffffff;
        box-shadow: 0 18px 36px rgba(13, 42, 19, 0.22);
    }

    .area-pill {
        transition: all 0.2s ease;
    }

    .area-pill:hover {
        transform: translateY(-2px);
    }

    .kost-card {
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(8px);
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }

    .kost-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 35px rgba(16, 48, 24, 0.24) !important;
    }

    .kost-card .kost-thumb {
        transition: transform 0.45s ease;
    }

    .kost-card:hover .kost-thumb {
        transform: scale(1.05);
    }
</style>

{{-- Hero Banner & Filter Daerah --}}
<div class="hero-glass-banner mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold"
                  style="background-color: rgba(255, 255, 255, 0.16); color: #dcfce7;">
                <i class="bi bi-houses-fill me-1"></i>Temukan Hunian Nyamanmu
            </span>
            <h3 class="fw-bold text-white mb-1">Pilih Daerah & Properti Kos</h3>
            <p class="text-white-50 small mb-0">
                Pilih daerah terlebih dahulu untuk melihat daftar kos dan jumlah kamar tersedia secara real-time
            </p>
        </div>
        <div class="bg-white bg-opacity-10 rounded-4 px-4 py-2 border border-white border-opacity-25 text-white">
            <div class="small text-white-50">Total Properti</div>
            <div class="fw-bold fs-5">{{ $kosts->count() }} Lokasi Kos</div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 pt-2 border-top border-white border-opacity-15">
        <a href="{{ route('home') }}"
           class="btn btn-sm rounded-pill px-3 py-2 fw-semibold area-pill {{ !$selectedArea ? 'bg-white text-dark shadow-sm' : 'btn-outline-light' }}">
            Semua Daerah
        </a>
        @foreach ($areas as $area)
            <a href="{{ route('home', ['area' => $area]) }}"
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold area-pill {{ $selectedArea === $area ? 'bg-white text-dark shadow-sm' : 'btn-outline-light' }}">
                <i class="bi bi-geo-alt-fill me-1"></i>{{ $area }}
            </a>
        @endforeach
    </div>
</div>

{{-- Daftar Kartu Properti Kos --}}
<div class="row g-4">
    @forelse ($kosts as $kost)
        @php
            $kostImg = $defaultKostImage;
            if (filled($kost->image)) {
                if (\Illuminate\Support\Str::startsWith($kost->image, ['http://', 'https://', 'data:image/'])) {
                    $kostImg = $kost->image;
                } else {
                    $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $kost->image), '/');
                    if (file_exists(public_path('storage/' . $cleanPath))) {
                        $kostImg = asset('storage/' . $cleanPath);
                    } elseif (file_exists(public_path($cleanPath))) {
                        $kostImg = asset($cleanPath);
                    }
                }
            }
            $areaInfo = \App\Http\Controllers\RoomController::splitArea($kost->area);
        @endphp

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('kost.show', $kost->slug) }}" class="text-decoration-none text-dark d-block h-100">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden kost-card">
                    <div class="position-relative overflow-hidden" style="height: 215px; background-color: #e8f3ea;">
                        <img src="{{ $kostImg }}"
                             class="w-100 h-100 kost-thumb"
                             alt="{{ $kost->name }}"
                             style="object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ $defaultKostImage }}';">
                        <span class="badge position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm"
                              style="background-color: rgba(27, 77, 36, 0.94);">
                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $areaInfo['sublocation'] }}
                        </span>
                    </div>

                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">{{ $kost->name }}</h5>
                            <p class="text-muted small mb-3" style="line-height: 1.5;">
                                <i class="bi bi-pin-map me-1 text-success"></i>{{ Str::limit($kost->address, 75) }}
                            </p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold text-wrap text-start"
                                  style="background-color: #dcfce7; color: #166534; max-width: 72%;">
                                <i class="bi bi-door-open-fill me-1"></i>Tersedia {{ $kost->available_rooms_count }} kamar
                            </span>
                            <span class="fw-bold small flex-shrink-0" style="color: #1b4d24;">
                                Pilih Kamar &rarr;
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="bg-white rounded-4 p-5 text-center shadow-sm">
                <i class="bi bi-house-slash fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted mb-0">Belum ada kos di daerah ini.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection