@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Admin Kos</h3>

@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 small d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-4">
            <div class="text-muted small">Total Kamar</div>
            <h4 class="fw-bold mb-0">{{ $totalRooms }} Kamar</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-4">
            <div class="text-muted small">Kamar Tersedia</div>
            <h4 class="fw-bold text-success mb-0">{{ $availableRooms }} Kamar</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 rounded-4">
            <div class="text-muted small">Total Pemasukan Lunas</div>
            <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Manajemen Kontrak & Tagihan Penghuni</h5>
@foreach($contracts as $contract)
<div class="card shadow-sm border-0 mb-3 rounded-4 overflow-hidden">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <strong>{{ $contract->user->name }}</strong> ({{ $contract->user->phone }}) —
            <span class="badge bg-dark">Kamar {{ $contract->room->room_number }}</span>
            <span class="text-muted small ms-2">{{ $contract->start_date }} s/d {{ $contract->end_date }}</span>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-{{ $contract->status === 'active' ? 'success' : ($contract->status === 'pending' ? 'warning text-dark' : 'secondary') }}">
                {{ strtoupper($contract->status) }}
            </span>

            @if($contract->status === 'pending')
                <form action="{{ route('admin.contracts.approve', $contract->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success">Approve Kontrak</button>
                </form>
            @elseif($contract->status === 'active')
                <form action="{{ route('admin.contracts.end', $contract->id) }}" method="POST" onsubmit="return confirm('Akhiri kontrak penghuni ini?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Akhiri Kontrak</button>
                </form>
            @endif
        </div>
    </div>
    <div class="card-body">
        @if($contract->status === 'active')
        <!-- Form Terbitkan Tagihan Bulanan Berikutnya -->
        <form action="{{ route('admin.invoices.store', $contract->id) }}" method="POST" class="row g-2 mb-3">
            @csrf
            <div class="col-md-4">
                <input type="text" name="month_period" class="form-control form-control-sm" placeholder="Periode (cth: Desember 2026)" required>
            </div>
            <div class="col-md-3">
                <input type="date" name="due_date" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark">+ Terbitkan Tagihan Baru</button>
            </div>
        </form>
        @endif

        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Periode Tagihan</th>
                        <th>Nominal</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Bukti & Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contract->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->month_period }}</td>
                        <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td>{{ $invoice->due_date }}</td>
                        <td>
                            @if($invoice->status === 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($invoice->status === 'pending_verification')
                                <span class="badge bg-info text-dark">Perlu Verifikasi</span>
                            @else
                                <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            @if($invoice->payment)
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
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#proofModal"
                                        data-proof-src="{{ $proofSrc }}"
                                        data-proof-tenant="{{ $contract->user->name }} (Kamar {{ $contract->room->room_number }})"
                                        data-proof-period="{{ $invoice->month_period }} - Rp {{ number_format($invoice->amount, 0, ',', '.') }}"
                                        data-proof-date="{{ $invoice->payment->payment_date ?? '-' }}"
                                        data-proof-note="{{ $invoice->payment->note ?? '-' }}"
                                        onclick="openProofModal(this)">
                                    <i class="bi bi-image me-1"></i>Cek Bukti
                                </button>

                                @if($invoice->payment->note)
                                    <span class="small text-muted ms-1">({{ $invoice->payment->note }})</span>
                                @endif
                            @endif

                            @if($invoice->status === 'pending_verification')
                                <form action="{{ route('admin.payments.verify', $invoice->id) }}" method="POST" class="d-inline ms-2">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Verifikasi Lunas</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

{{-- Modal Preview Bukti Pembayaran (Anti-404 di Wasmer) --}}
<div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(125deg, #143e1d 0%, #1b4d24 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="proofModalLabel">
                        <i class="bi bi-receipt-cutoff me-2"></i>Bukti Pembayaran Penghuni
                    </h5>
                    <small class="text-white-50" id="proofModalSubtitle"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-light">
                <div class="bg-white rounded-3 p-3 border mb-3 text-start small">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <span class="text-muted">Tagihan:</span>
                            <strong class="d-block text-dark" id="proofModalPeriod"></strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted">Tanggal Bayar:</span>
                            <strong class="d-block text-dark" id="proofModalDate"></strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted">Catatan:</span>
                            <strong class="d-block text-dark" id="proofModalNote"></strong>
                        </div>
                    </div>
                </div>

                <div id="proofImageContainer">
                    <img id="proofModalImg"
                         src=""
                         alt="Bukti Pembayaran"
                         class="img-fluid rounded-3 shadow-sm border"
                         style="max-height: 460px; object-fit: contain;">
                </div>

                <div id="proofMissingAlert" class="alert alert-warning border-0 rounded-3 small mb-0 d-none">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    File bukti pembayaran lama ini terhapus saat server Wasmer restart sebelumnya. Minta penghuni mengunggah ulang bukti pembayaran yang baru.
                </div>
            </div>
            <div class="modal-footer border-0 bg-white px-4 py-3">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openProofModal(btn) {
        const src = btn.getAttribute('data-proof-src');
        const tenant = btn.getAttribute('data-proof-tenant');
        const period = btn.getAttribute('data-proof-period');
        const date = btn.getAttribute('data-proof-date');
        const note = btn.getAttribute('data-proof-note');

        document.getElementById('proofModalSubtitle').textContent = tenant;
        document.getElementById('proofModalPeriod').textContent = period;
        document.getElementById('proofModalDate').textContent = date;
        document.getElementById('proofModalNote').textContent = note;

        const imgEl = document.getElementById('proofModalImg');
        const imgContainer = document.getElementById('proofImageContainer');
        const missingAlert = document.getElementById('proofMissingAlert');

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