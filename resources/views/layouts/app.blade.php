<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'KosApp') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @php
        $globalBgImage = file_exists(public_path('images/bg-kos.jpeg'))
            ? asset('images/bg-kos.jpeg')
            : 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80';
        $adminWaDisplay = '0819822503';
        $adminWaInternational = '62819822503';
    @endphp
    <style>
        body {
            background: linear-gradient(135deg, rgba(16, 48, 24, 0.55) 0%, rgba(27, 77, 36, 0.42) 50%, rgba(240, 253, 244, 0.85) 100%),
                        url('{{ $globalBgImage }}') center/cover no-repeat fixed !important;
            min-height: 100vh;
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
        }
        .btn-kos-solid {
            background-color: #1b4d24;
            color: #ffffff;
            border-radius: 10px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .btn-kos-solid:hover {
            background-color: #143b1b;
            color: #ffffff;
        }
        .btn-kos-solid:active {
            transform: scale(0.99);
        }
        .floating-complaint-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background: linear-gradient(135deg, #1b4d24 0%, #15803d 100%);
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 999px;
            padding: 0.7rem 1.25rem;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 10px 25px rgba(20, 59, 27, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .floating-complaint-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(20, 59, 27, 0.45);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-house-door-fill" style="color: #1b4d24;"></i>
                <span>KosApp</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <span class="text-muted small me-2">Halo, <strong>{{ auth()->user()->name }}</strong></span>

                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary bg-white text-dark px-3 py-2 small fw-semibold rounded-3">
                                Dashboard Admin
                            </a>
                            <a href="{{ route('admin.kosts.index') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                                Kelola Lokasi Kost
                            </a>
                        @elseif (auth()->user()->role === 'penghuni')
                            <a href="{{ route('penghuni.dashboard') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                                Dashboard Penghuni
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger px-3 py-2 small fw-semibold rounded-3">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary bg-white text-dark px-3 py-2 small fw-semibold rounded-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @yield('content')
    </main>

    {{-- Tombol Mengambang Pengaduan Kendala --}}
    <button type="button"
            class="btn floating-complaint-btn d-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#complaintModal">
        <i class="bi bi-headset fs-5"></i>
        <span>Pusat Pengaduan</span>
    </button>

    {{-- Modal Form Pengaduan Kendala --}}
    <div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(125deg, #143e1d 0%, #1b4d24 100%);">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="complaintModalLabel">
                            <i class="bi bi-chat-square-text-fill me-2"></i>Form Pengaduan & Kendala
                        </h5>
                        <small class="text-white-50">Layanan Bantuan Admin KosApp: {{ $adminWaDisplay }}</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form onsubmit="submitComplaint(event)">
                    <div class="modal-body p-4">
                        <div class="alert alert-success border-0 small py-2 px-3 rounded-3 d-flex align-items-center justify-content-between mb-3" style="background-color: #e8f3ea; color: #1b4d24;">
                            <span><i class="bi bi-whatsapp me-1 fw-bold"></i> Hotline Admin: <strong>{{ $adminWaDisplay }}</strong></span>
                            <a href="https://wa.me/{{ $adminWaInternational }}" target="_blank" rel="noopener noreferrer" class="fw-bold text-decoration-none" style="color: #1b4d24;">
                                Chat Langsung &rarr;
                            </a>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text"
                                   id="complaint_name"
                                   class="form-control rounded-3"
                                   value="{{ auth()->check() ? auth()->user()->name : '' }}"
                                   placeholder="Masukkan nama Anda"
                                   required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor WhatsApp Anda</label>
                                <input type="tel"
                                       id="complaint_phone"
                                       class="form-control rounded-3"
                                       value="{{ auth()->check() ? (auth()->user()->phone ?? '') : '' }}"
                                       placeholder="081234567890"
                                       required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori Kendala</label>
                                <select id="complaint_category" class="form-select rounded-3" required>
                                    <option value="Fasilitas Kamar / Air / Listrik">Fasilitas Kamar / Air / Listrik</option>
                                    <option value="Pembayaran & Tagihan">Pembayaran & Tagihan</option>
                                    <option value="Pengajuan Sewa / Kontrak">Pengajuan Sewa / Kontrak</option>
                                    <option value="Akun & Login Aplikasi">Akun & Login Aplikasi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Lokasi Kos & Nomor Kamar (Opsional)</label>
                            <input type="text"
                                   id="complaint_room"
                                   class="form-control rounded-3"
                                   placeholder="Contoh: Rukita - Kamar A02">
                        </div>

                        <div class="mb-1">
                            <label class="form-label small fw-semibold">Detail Kendala / Keluhan</label>
                            <textarea id="complaint_message"
                                      class="form-control rounded-3"
                                      rows="3"
                                      placeholder="Jelaskan kendala yang Anda alami secara singkat..."
                                      required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-kos-solid border-0 px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp"></i>
                            <span>Kirim Pengaduan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function submitComplaint(e) {
            e.preventDefault();
            const adminWa = '{{ $adminWaInternational }}';
            const name = document.getElementById('complaint_name').value.trim();
            const phone = document.getElementById('complaint_phone').value.trim();
            const category = document.getElementById('complaint_category').value;
            const room = document.getElementById('complaint_room').value.trim() || '-';
            const message = document.getElementById('complaint_message').value.trim();

            const text = `*PENGADUAN KENDALA - KOSAPP*\n\n`
                + `*Nama:* ${name}\n`
                + `*No. WA:* ${phone}\n`
                + `*Kategori:* ${category}\n`
                + `*Kos / Kamar:* ${room}\n`
                + `*Detail Kendala:*\n${message}`;

            const waUrl = `https://wa.me/${adminWa}?text=${encodeURIComponent(text)}`;
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        }
    </script>
</body>
</html>