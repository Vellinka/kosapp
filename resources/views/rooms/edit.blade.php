@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <a href="{{ route('admin.rooms.index', $room->kost_id ? ['kost_id' => $room->kost_id] : []) }}"
               class="text-decoration-none small fw-semibold"
               style="color: #1b4d24;">
                &larr; Kembali ke Daftar Kamar
            </a>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <h4 class="fw-bold text-dark mb-1">Edit Kamar {{ $room->room_number }}</h4>
            <p class="text-muted small mb-4">Perbarui data kamar, harga sewa, status, atau lokasi kos</p>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Lokasi Kost</label>
                    <select name="kost_id" class="form-select rounded-3 py-2" required>
                        <option value="">-- Pilih Lokasi Kost --</option>
                        @foreach ($kosts as $kost)
                            <option value="{{ $kost->id }}" {{ (string) old('kost_id', $room->kost_id) === (string) $kost->id ? 'selected' : '' }}>
                                {{ $kost->name }} ({{ $kost->area }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor Kamar</label>
                    <input type="text" name="room_number" class="form-control rounded-3 py-2" value="{{ old('room_number', $room->room_number) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Harga per Bulan (Rp)</label>
                    <input type="number" name="price_per_month" class="form-control rounded-3 py-2" value="{{ old('price_per_month', $room->price_per_month ?? $room->price ?? 0) }}" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Status Kamar</label>
                    @php
                        $currentStatus = strtolower((string) old('status', $room->status));
                        $isAvail = in_array($currentStatus, ['available', 'tersedia', 'kosong']);
                    @endphp
                    <select name="status" class="form-select rounded-3 py-2" required>
                        <option value="available" {{ $isAvail ? 'selected' : '' }}>Tersedia (available)</option>
                        <option value="occupied" {{ !$isAvail ? 'selected' : '' }}>Terisi (occupied)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tipe & Fasilitas (Deskripsi)</label>
                    <textarea name="description" rows="2" class="form-control rounded-3">{{ old('description', $room->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">URL Foto Kamar (Opsional)</label>
                    <input type="text" name="image" class="form-control rounded-3 py-2" value="{{ old('image', $room->image) }}">
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection