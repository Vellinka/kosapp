@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold text-dark mb-1">Kelola Daerah & Properti Kos</h3>
        <p class="text-muted small mb-0">Kelola data kos, export laporan Excel/PDF, atau tambah lokasi baru</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary bg-white rounded-3 px-3 py-2 small fw-semibold">
            &larr; Dashboard
        </a>
        <a href="{{ route('admin.reports.excel') }}" class="btn btn-outline-success bg-white rounded-3 px-3 py-2 small fw-semibold">
            Export Excel
        </a>
        <a href="{{ route('admin.reports.print') }}" target="_blank" class="btn btn-outline-dark bg-white rounded-3 px-3 py-2 small fw-semibold">
            Print / PDF
        </a>
        <a href="{{ route('admin.kosts.create') }}" class="btn-kos-solid px-4 py-2 small text-decoration-none">
            + Tambah Lokasi Kost
        </a>
    </div>
</div>

@if ($regions->isNotEmpty())
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <span class="text-muted small fw-semibold">Tambah cepat di daerah:</span>
        @foreach ($regions as $region)
            <a href="{{ route('admin.kosts.create', ['region' => $region]) }}"
               class="btn btn-sm rounded-pill px-3 bg-white border text-dark fw-semibold">
                + {{ $region }}
            </a>
        @endforeach
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success rounded-3 small">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-4 shadow-sm border border-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama Kos</th>
                    <th>Daerah / Lokasi</th>
                    <th>Alamat</th>
                    <th>Jumlah Kamar</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kosts as $kost)
                    @php
                        $areaInfo = \App\Http\Controllers\RoomController::splitArea($kost->area);
                    @endphp
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $kost->name }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #e8f3ea; color: #1b4d24;">
                                {{ $areaInfo['region'] }} &bull; {{ $areaInfo['sublocation'] }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $kost->address ?? '-' }}</td>
                        <td>{{ $kost->rooms_count }} kamar</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                <a href="{{ route('admin.rooms.index', ['kost_id' => $kost->id]) }}"
                                   class="btn-kos-solid px-3 py-1 small text-decoration-none">
                                    Kelola Kamar
                                </a>
                                <a href="{{ route('admin.kosts.edit', $kost) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    Edit
                                </a>
                                <form action="{{ route('admin.kosts.destroy', $kost) }}" method="POST" onsubmit="return confirm('Hapus properti kos ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data lokasi kos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection