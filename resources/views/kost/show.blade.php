@extends('layouts.app')

@section('content')
@php
    $fallbackImages = [
        'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800',
        'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800',
        'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800',
    ];
    $mapsQuery = urlencode(trim($kost->name . ' ' . $kost->address . ' ' . $kost->area));
@endphp

<div class="mb-4">
    <a href="{{ route('home') }}" class="text-decoration-none small fw-semibold d-inline-block mb-2" style="color: #1b4d24;">
        &larr; Kembali ke Pilihan Daerah & Kos
    </a>
    <div class="bg-white rounded-4 p-4 shadow-sm border border-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge rounded-pill px-3 py-1 mb-2" style="background-color: #e8f3ea; color: #1b4d24;">
                    <i class="bi bi-geo-alt-fill me-1"></i>{{ $kost->area }}
                </span>
                <h3 class="fw-bold text-dark mb-1">{{ $kost->name }}</h3>
                <p class="text-muted small mb-0">{{ $kost->address }}</p>
            </div>
            <div class="text-md-end">
                <span class="fw-bold fs-5" style="color: #1b4d24;">{{ $rooms->count() }} Kamar</span>
                <div class="text-muted small">Pilih kamar untuk mengajukan sewa</div>
            </div>
        </div>

        {{-- Lokasi Google Maps --}}
        <div class="mt-3 pt-3 border-top">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <span class="small fw-semibold text-dark">
                    <i class="bi bi-map me-1" style="color: #1b4d24;"></i>Lokasi Properti Kos
                </span>
                <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-sm rounded-pill px-3 fw-semibold"
                   style="background-color: #e8f3ea; color: #1b4d24;">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Google Maps
                </a>
            </div>
            <div class="rounded-3 overflow-hidden border" style="height: 220px;">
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
    <div class="alert alert-success rounded-3 small">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger rounded-3 small">
        {{ $errors->first() }}
    </div>
@endif

<div class="row g-4">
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
            <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden bg-white">
                <div class="position-relative" style="height: 195px; background-color: #eef3ef;">
                    <img src="{{ $imgSrc }}"
                         alt="Kamar {{ $room->room_number }}"
                         class="w-100 h-100"
                         style="object-fit: cover;"
                         onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                    <span class="badge rounded-pill position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm {{ $isAvailable ? 'bg-success' : 'bg-secondary' }}">
                        {{ $isAvailable ? 'Tersedia' : 'Terisi' }}
                    </span>
                </div>

                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h5 class="fw-bold text-dark mb-0">Kamar {{ $room->room_number }}</h5>
                        </div>
                        <div class="text-muted small fw-semibold mb-2">
                            {{ $room->type ?? 'Kamar Kos' }}
                        </div>
                        @if (filled($room->description))
                            <p class="text-muted small mb-3" style="line-height: 1.5;">
                                {{ $room->description }}
                            </p>
                        @endif
                    </div>

                    <div class="pt-3 border-top">
                        <div class="fw-bold fs-6 mb-3" style="color: #1b4d24;">
                            Rp {{ number_format($room->price_per_month ?? $room->price ?? 0, 0, ',', '.') }}
                            <span class="text-muted fw-normal small">/ bulan</span>
                        </div>

                        @if ($isAvailable)
                            @auth
                                @if (auth()->user()->role === 'penghuni')
                                    <form action="{{ route('penghuni.contracts.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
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
                                   class="btn-kos-solid w-100 py-2 text-center d-block text-decoration-none">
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