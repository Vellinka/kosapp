@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="{{ route('admin.kosts.index') }}" class="text-decoration-none small fw-semibold d-inline-block mb-1" style="color: #1b4d24;">
            &larr; Kembali ke Kelola Lokasi Kost
        </a>
        <h3 class="fw-bold text-dark mb-0">
            Kelola Kamar {{ isset($selectedKost) && $selectedKost ? '- ' . $selectedKost->name . ' (' . $selectedKost->area . ')' : '' }}
        </h3>
    </div>
    <a href="{{ route('admin.rooms.create', isset($selectedKost) && $selectedKost ? ['kost_id' => $selectedKost->id] : []) }}"
       class="btn-kos-solid px-4 py-2 small text-decoration-none">
        + Tambah Kamar
    </a>
</div>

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
                    <th class="ps-4">No. Kamar</th>
                    <th>Lokasi Kost</th>
                    <th>Harga / Bulan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    @php
                        $isAvailable = in_array(strtolower((string) $room->status), ['available', 'tersedia', 'kosong']);
                    @endphp
                    <tr>
                        <td class="ps-4 fw-semibold">Kamar {{ $room->room_number }}</td>
                        <td>{{ $room->kost->name ?? '-' }} <span class="text-muted small">({{ $room->kost->area ?? '-' }})</span></td>
                        <td>Rp {{ number_format($room->price_per_month ?? $room->price ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $isAvailable ? 'bg-success' : 'bg-secondary' }}">
                                {{ $isAvailable ? 'Tersedia' : 'Terisi' }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $room->description ?? '-' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    Edit
                                </a>
                                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada kamar untuk lokasi kos ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection