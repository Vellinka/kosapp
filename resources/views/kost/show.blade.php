@extends('layouts.app')

@section('content')
@php
    $pageBgImage = file_exists(public_path('images/bg-kos.jpeg'))
        ? asset('images/bg-kos.jpeg')
        : 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80';
    $fallbackImages = [
        'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800',
        'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800',
        'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800',
    ];
    $mapsQuery = urlencode(trim($kost->name . ' ' . $kost->address . ' ' . $kost->area));
    $kostFacilities = array_filter(array_map('trim', explode(',', (string) $kost->description)));
@endphp

<style>
    body {
        background: linear-gradient(135deg, rgba(16, 48, 24, 0.55) 0%, rgba(27, 77, 36, 0.42) 50%, rgba(240, 253, 244, 0.85) 100%),
                    url('{{ $pageBgImage }}') center/cover no-repeat fixed !important;
        min-height: 100vh;
    }
    .navbar {
        background-color: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: blur(8px);
    }
    .back-link-pill {
        background-color: rgba(255, 255, 255, 0.92);
        color: #1b4d24;
        padding: 0.45rem 1rem;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.2s ease;
    }
    .back-link-pill:hover {
        background-color: #ffffff;
        color: #143d1c;
        transform: translateX(-3px);
    }
    .room-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .room-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(27, 77, 36, 0.18) !important;
    }
    .room-card .room-img {
        transition: transform 0.4s ease;
    }
    .room-card:hover .room-img {
        transform: scale(1.04);
    }
</style>

<div class="mb-4">
    <a href="{{ route('home') }}" class="text-decoration-none small fw-semibold d-inline-flex align-items-center gap-1 mb-3 back-link-pill">
        <i class="bi bi-arrow-left"></i> Kembali ke Pilihan Daerah & Kos
    </a>

    <div class="rounded-4 p-4 shadow-sm border-0 position-relative overflow-hidden"
         style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(243, 250, 245, 0.96) 100%);">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background-color: #dcfce7; color: #166534;">
                    <i class="bi bi-geo-alt-fill me-1"></i>{{ $kost->area }}
                </span>
                <h3 class="fw-bold text-dark mb-1">{{ $kost->name }}</h3>
                <p class="text-muted small mb-0">
                    <i class="bi bi-pin-map me-1"></i>{{ $kost->address }}
                </p>
            </div>
            <div class="text-md-end bg-white px-4 py-2 rounded-3 shadow-sm border">
                <span class="fw-bold fs-4" style="color: #1b4d24;">{{ $rooms->count() }} Kamar</span>
                <div class="text-muted small">Pilih kamar & tanggal masuk di bawah</div>
            </div>
        </div>

        {{-- Daftar Fasilitas Kos + Ikon --}}
        @if (!empty($kostFacilities))
            <div class="mt-4 pt-3 border-top">
                <span class="small fw-semibold text-dark d-block mb-2">
                    <i class="bi bi-stars me-1" style="color: #1b4d24;"></i>Fasilitas Properti Kos
                </span>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($kostFacilities as $facility)
                        <span class="badge rounded-pill px-3 py-2 fw-medium d-inline-flex align-items-center gap-2"
                              style="background-color: #eef7f0; color: #1b4d24; border: 1px solid #cde4d2; font-size: 0.8rem;">
                            <i class="bi {{ \App\Http\Controllers\KostController::getFacilityIcon($facility) }}"></i>
                            <span>{{ $facility }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Lokasi Google Maps --}}
        <div class="mt-4 pt-3 border-top">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <span class="small fw-semibold text-dark">
                    <i class="bi bi-map-fill me-1" style="color: #1b4d24;"></i>Lokasi Properti Kos
                </span>
                <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-sm rounded-pill px-3 fw-semibold"
                   style="background-color: #e8f3ea; color: #1b4d24;">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Google Maps
                </a>
            </div>
            <div class="rounded-3 overflow-hidden border shadow-sm" style="height: 220px;">
                <iframe
                    width="100%"
                    height="100%"
                    style="border: 0;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q={{ $mapsQuery }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 small d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 small d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<div class="row g-4 mt-1">
    @forelse ($rooms as $index => $room)
        @php
            $defaultImg = $fallbackImages[$index % count($fallbackImages)];
            $imgSrc = $defaultImg;

            if (filled($room->image)) {
                if (\Illuminate\Support\Str::startsWith($room->image, ['http://', 'https://'])) {
                    $imgSrc = $room->image;
                } else {
                    $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $room->image), '/');
                    if (file_exists(public_path('storage/' . $cleanPath))) {
                        $imgSrc = asset('storage/' . $cleanPath);
                    } elseif (file_exists(public_path($cleanPath))) {
                        $imgSrc = asset($cleanPath);
                    }
                }
            }

            $isAvailable = in_array(strtolower((string) $room->status), ['available', 'tersedia', 'kosong']);
        @endphp

        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden bg-white room-card">
                <div class="position-relative" style="height: 205px; background-color: #eef3ef;">
                    <img src="{{ $imgSrc }}"
                         alt="Kamar {{ $room->room_number }}"
                         class="w-100 h-100 room-img"
                         style="object-fit: cover;"
                         onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                    <span class="badge rounded-pill position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm {{ $isAvailable ? 'bg-success' : 'bg-secondary' }}">
                        {{ $isAvailable ? '● Tersedia' : '● Terisi' }}
                    </span>
                    <span class="badge rounded-pill position-absolute bottom-0 start-0 m-3 px-3 py-1 bg-dark bg-opacity-75 text-white">
                        {{ $room->type ?? 'Kamar Kos' }}
                    </span>
                </div>

                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <h5 class="fw-bold text-dark mb-0">Kamar {{ $room->room_number }}</h5>
                            <span class="fw-bold fs-6" style="color: #1b4d24;">
                                Rp {{ number_format($room->price_per_month ?? $room->price ?? 0, 0, ',', '.') }}
                                <span class="text-muted fw-normal small">/bln</span>
                            </span>
                        </div>

                        @if (filled($room->description))
                            <p class="text-muted small mb-3" style="line-height: 1.55;">
                                {{ $room->description }}
                            </p>
                        @else
                            <p class="text-muted small mb-3" style="line-height: 1.55;">
                                Kamar nyaman, bersih, siap huni dengan akses strategis.
                            </p>
                        @endif
                    </div>

                    <div class="pt-3 border-top">
                        @if ($isAvailable)
                            @auth
                                @if (auth()->user()->role === 'penghuni')
                                    <form action="{{ route('penghuni.contracts.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">

                                        <div class="row g-2 mb-3">
                                            <div class="col-7">
                                                <label class="form-label small text-muted fw-semibold mb-1">Tanggal Masuk</label>
                                                <input type="date"
                                                       name="start_date"
                                                       class="form-control form-control-sm rounded-3"
                                                       value="{{ old('start_date', date('Y-m-d')) }}"
                                                       min="{{ date('Y-m-d') }}"
                                                       required>
                                            </div>
                                            <div class="col-5">
                                                <label class="form-label small text-muted fw-semibold mb-1">Durasi (Bln)</label>
                                                <input type="number"
                                                       name="duration_months"
                                                       class="form-control form-control-sm rounded-3"
                                                       value="{{ old('duration_months', 1) }}"
                                                       min="1"
                                                       max="12"
                                                       required>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn-kos-solid w-100 py-2 border-0 rounded-3 fw-semibold">
                                            Ajukan Sewa Kamar
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="btn btn-outline-secondary w-100 py-2 rounded-3 fw-semibold small text-decoration-none">
                                        Kelola di Dashboard Admin
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="btn-kos-solid w-100 py-2 text-center d-block text-decoration-none rounded-3 fw-semibold">
                                    Login untuk Ajukan Sewa
                                </a>
                            @endauth
                        @else
                            <button class="btn btn-secondary w-100 py-2 rounded-3" disabled>
                                Sudah Terisi
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="bg-white rounded-4 p-5 text-center shadow-sm">
                <p class="text-muted mb-0">Belum ada kamar di kos ini.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection