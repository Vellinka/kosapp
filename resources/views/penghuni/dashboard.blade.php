@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard Penghuni</h3>
        <p class="text-muted small mb-0">Kelola pengajuan sewa, perpanjangan kontrak, dan tagihan bulanan Anda.</p>
    </div>
</div>

{{-- Alert Notifikasi Sukses & Validasi --}}
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
        {{ session('success') }}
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

<!-- Form Pengajuan Kontrak Baru -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white fw-bold py-3 border-bottom">Ajukan Sewa Kamar Baru</div>
    <div class="card-body p-4">
        <form action="{{ route('penghuni.contracts.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Kamar Tersedia</label>
                <select name="room_id" class="form-select" required>
                    <option value="">-- Pilih Kamar --</option>
                    @foreach(($availableRooms ?? []) as $room)
                        <option value="{{ $room->id }}">
                            Kamar {{ $room->room_number }} - Rp {{ number_format($room->price_per_month ?? $room->price ?? 0, 0, ',', '.') }}/bln
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Mulai Masuk</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Durasi Sewa (Bulan)</label>
                <input type="number" name="duration_months" class="form-control" value="{{ old('duration_months', 1) }}" min="1" max="12" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success fw-semibold w-100">Ajukan</button>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Kontrak & Tagihan Penghuni -->
@forelse(($contracts ?? []) as $contract)
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <strong>Kamar {{ $contract->room?->room_number ?? 'Tidak Diketahui' }}</strong>
            <span class="text-muted small ms-2">({{ $contract->start_date }} s/d {{ $contract->end_date }})</span>
        </div>
        <div>
            <span class="badge rounded-pill px-3 py-2 bg-{{ $contract->status === 'active' ? 'success' : ($contract->status === 'pending' ? 'warning text-dark' : 'secondary') }}">
                {{ strtoupper($contract->status) }}
            </span>
        </div>
    </div>
    <div class="card-body p-4">
        @if($contract->status === 'active')
        <div class="d-flex flex-wrap gap-2 mb-3">
            <!-- Form Perpanjang -->
            <form action="{{ route('penghuni.contracts.extend', $contract->id) }}" method="POST" class="d-flex gap-2">
                @csrf @method('PATCH')
                <input type="number" name="extra_months" class="form-control form-control-sm" style="width: 80px;" value="1" min="1" max="12" required>
                <button type="submit" class="btn btn-sm btn-outline-primary">Perpanjang (Bulan)</button>
            </form>

            <!-- Tombol Keluar -->
            <form action="{{ route('penghuni.contracts.checkout', $contract->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengakhiri kontrak dan keluar kos?')">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-danger">Berhenti / Keluar Kos</button>
            </form>
        </div>
        @endif

        <h6 class="fw-bold mt-3 mb-3">Riwayat Tagihan Bulanan</h6>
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
                    @forelse(($contract->invoices ?? []) as $invoice)
                    <tr>
                        <td>{{ $invoice->month_period }}</td>
                        <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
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
                                <form action="{{ route('penghuni.payments.store', $invoice->id) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                    @csrf
                                    <input type="file" name="proof_image" class="form-control form-control-sm" accept="image/*" required>
                                    <input type="text" name="note" class="form-control form-control-sm" placeholder="Catatan (opsional)">
                                    <button type="submit" class="btn btn-sm btn-dark">Upload Bukti</button>
                                </form>
                            @elseif($invoice->payment)
                                <a href="{{ asset('storage/' . $invoice->payment->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat Bukti</a>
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
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body text-center py-5">
        <p class="text-muted mb-0">Anda belum memiliki kontrak sewa kamar aktif. Silakan ajukan sewa kamar baru melalui formulir di atas.</p>
    </div>
</div>
@endforelse
@endsection