@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Dashboard Admin Kos</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="text-muted small">Total Kamar</div>
            <h4 class="fw-bold mb-0">{{ $totalRooms }} Kamar</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="text-muted small">Kamar Tersedia</div>
            <h4 class="fw-bold text-success mb-0">{{ $availableRooms }} Kamar</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="text-muted small">Total Pemasukan Lunas</div>
            <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Manajemen Kontrak & Tagihan Penghuni</h5>
@foreach($contracts as $contract)
<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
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
                            <a href="{{ asset('storage/' . $invoice->payment->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-primary">Cek Bukti</a>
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
@endforeach
@endsection