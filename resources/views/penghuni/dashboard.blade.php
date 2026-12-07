@extends('layouts.app')

@section('content')
@php
    $pageBgImage = file_exists(public_path('images/bg-kos.jpeg'))
        ? asset('images/bg-kos.jpeg')
        : 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1600&q=80';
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
    .dashboard-header-banner {
        background: linear-gradient(125deg, rgba(20, 62, 29, 0.90) 0%, rgba(27, 77, 36, 0.82) 100%);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(13, 42, 19, 0.18);
    }
</style>

{{-- Header Banner Dashboard --}}
<div class="dashboard-header-banner d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-white mb-1">Dashboard Penghuni</h3>
        <p class="text-white-50 small mb-0">Kelola kontrak sewa aktif, perpanjangan masa sewa, dan riwayat tagihan bulanan Anda.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold small shadow-sm" style="color: #1b4d24;">
        <i class="bi bi-search me-1"></i>Lihat Daftar Kos
    </a>
</div>

{{-- Alert Notifikasi Sukses & Validasi --}}
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Daftar Kontrak Aktif / Riwayat Sewa Penghuni --}}
@forelse($contracts as $contract)
<div class="card shadow-sm border-0 rounded-4 mb-4 bg-white">
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <span class="fw-bold fs-5 text-dark">
                Kamar {{ $contract->room?->room_number ?? 'Tidak Diketahui' }}
            </span>
            @if($contract->room?->kost)
                <span class="badge rounded-pill ms-2 px-3 py-1" style="background-color: #e8f3ea; color: #1b4d24;">
                    {{ $contract->room->kost->name }}
                </span>
            @endif
            <div class="text-muted small mt-1">
                <i class="bi bi-calendar-range me-1"></i>Periode Sewa: <strong>{{ $contract->start_date }}</strong> s/d <strong>{{ $contract->end_date }}</strong>
            </div>
        </div>
        <div>
            <span class="badge rounded-pill px-3 py-2 bg-{{ $contract->status === 'active' ? 'success' : ($contract->status === 'pending' ? 'warning text-dark' : 'secondary') }}">
                {{ $contract->status === 'active' ? '● AKTIF' : ($contract->status === 'pending' ? '● MENUNGGU KONFIRMASI' : strtoupper($contract->status)) }}
            </span>
        </div>
    </div>

    <div class="card-body p-4">
        @if($contract->status === 'active')
        <div class="p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background-color: #f8faf9; border: 1px solid #e2ece5;">
            {{-- Form Perpanjang Masa Sewa --}}
            <form action="{{ route('penghuni.contracts.extend', $contract->id) }}" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                @csrf @method('PATCH')
                <label class="small fw-semibold text-dark mb-0 me-1">Perpanjang Sewa:</label>
                <div class="input-group input-group-sm" style="width: 130px;">
                    <input type="number" name="extra_months" class="form-control" value="1" min="1" max="12" required>
                    <span class="input-group-text">Bulan</span>
                </div>
                <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">
                    <i class="bi bi-plus-circle me-1"></i>Perpanjang
                </button>
            </form>

            {{-- Tombol Berhenti / Keluar Kos --}}
            <form action="{{ route('penghuni.contracts.checkout', $contract->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengakhiri kontrak dan keluar kos?')">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Berhenti / Keluar Kos
                </button>
            </form>
        </div>
        @endif

        <h6 class="fw-bold mb-3 text-dark">
            <i class="bi bi-receipt me-1" style="color: #1b4d24;"></i>Riwayat Tagihan Bulanan
        </h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contract->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->month_period }}</td>
                        <td class="fw-semibold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td>{{ $invoice->due_date }}</td>
                        <td>
                            @if($invoice->status === 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($invoice->status === 'pending_verification')
                                <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                            @else
                                <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            @if($invoice->status === 'unpaid')
                                <form action="{{ route('penghuni.payments.store', $invoice->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2">
                                    @csrf
                                    <input type="file" name="proof_image" class="form-control form-control-sm" style="max-width: 210px;" accept="image/jpg,image/jpeg,image/png,image/webp" required>
                                    <input type="text" name="note" class="form-control form-control-sm" style="max-width: 160px;" placeholder="Catatan (opsional)">
                                    <button type="submit" class="btn btn-sm btn-dark">Upload Bukti</button>
                                </form>
                            @elseif($invoice->payment)
                                @php
                                    $rawProof = (string) $invoice->payment->proof_image;
                                    $proofSrc = '';

                                    if (\Illuminate\Support\Str::startsWith($rawProof, ['data:image/', 'http://', 'https://'])) {
                                        $proofSrc = $rawProof;
                                    } else {
                                        $cleanProof = ltrim(preg_replace('#^(storage/|public/)#', '', $rawProof), '/');
                                        if (file_exists(public_path('storage/' . $cleanProof))) {
                                            $proofSrc = asset('storage/' . $cleanProof);
                                        } elseif (file_exists(public_path($cleanProof))) {
                                            $proofSrc = asset($cleanProof);
                                        }
                                    }
                                @endphp

                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#tenantProofModal"
                                        data-proof-src="{{ $proofSrc }}"
                                        data-proof-period="{{ $invoice->month_period }} - Rp {{ number_format($invoice->amount, 0, ',', '.') }}"
                                        data-proof-date="{{ $invoice->payment->payment_date ?? '-' }}"
                                        data-proof-note="{{ $invoice->payment->note ?? '-' }}"
                                        onclick="openTenantProofModal(this)">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@empty
{{-- Tampilan Kosong Jika Belum Menyewa Kamar --}}
<div class="card shadow-sm border-0 rounded-4 bg-white">
    <div class="card-body text-center py-5 px-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
             style="width: 68px; height: 68px; background-color: #e8f3ea; color: #1b4d24;">
            <i class="bi bi-door-closed fs-2"></i>
        </div>
        <h5 class="fw-bold text-dark mb-2">Belum Ada Kamar yang Disewa</h5>
        <p class="text-muted small mx-auto mb-4" style="max-width: 440px;">
            Anda belum memiliki pengajuan atau kontrak sewa kamar aktif saat ini. Silakan pilih properti kos dan kamar yang tersedia terlebih dahulu.
        </p>
        <a href="{{ route('home') }}" class="btn-kos-solid px-4 py-2 text-decoration-none rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
            <i class="bi bi-buildings"></i>
            <span>Pilih Daerah & Properti Kos</span>
        </a>
    </div>
</div>
@endforelse

{{-- Modal Preview Bukti Pembayaran Penghuni --}}
<div class="modal fade" id="tenantProofModal" tabindex="-1" aria-labelledby="tenantProofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(125deg, #143e1d 0%, #1b4d24 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="tenantProofModalLabel">
                        <i class="bi bi-receipt-cutoff me-2"></i>Bukti Pembayaran Anda
                    </h5>
                    <small class="text-white-50" id="tenantProofPeriod"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-light">
                <div class="bg-white rounded-3 p-3 border mb-3 text-start small">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <span class="text-muted">Tanggal Unggah:</span>
                            <strong class="d-block text-dark" id="tenantProofDate"></strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted">Catatan Pembayaran:</span>
                            <strong class="d-block text-dark" id="tenantProofNote"></strong>
                        </div>
                    </div>
                </div>

                <div id="tenantProofImgContainer">
                    <img id="tenantProofImg"
                         src=""
                         alt="Bukti Pembayaran"
                         class="img-fluid rounded-3 shadow-sm border"
                         style="max-height: 460px; object-fit: contain;">
                </div>

                <div id="tenantProofMissingAlert" class="alert alert-warning border-0 rounded-3 small mb-0 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Gambar bukti pembayaran lama tidak tersedia karena reset server sebelumnya.
                </div>
            </div>
            <div class="modal-footer border-0 bg-white px-4 py-3">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openTenantProofModal(btn) {
        const src = btn.getAttribute('data-proof-src');
        const period = btn.getAttribute('data-proof-period');
        const date = btn.getAttribute('data-proof-date');
        const note = btn.getAttribute('data-proof-note');

        document.getElementById('tenantProofPeriod').textContent = period;
        document.getElementById('tenantProofDate').textContent = date;
        document.getElementById('tenantProofNote').textContent = note;

        const imgEl = document.getElementById('tenantProofImg');
        const imgContainer = document.getElementById('tenantProofImgContainer');
        const missingAlert = document.getElementById('tenantProofMissingAlert');

        if (src) {
            imgEl.src = src;
            imgContainer.classList.remove('d-none');
            missingAlert.classList.add('d-none');
        } else {
            imgEl.src = '';
            imgContainer.classList.add('d-none');
            missingAlert.classList.remove('d-none');
        }
    }
</script>
@endsection