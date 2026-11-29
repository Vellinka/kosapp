@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <a href="{{ route('admin.rooms.index', isset($selectedKostId) && $selectedKostId ? ['kost_id' => $selectedKostId] : []) }}"
               class="text-decoration-none small fw-semibold"
               style="color: #1b4d24;">
                &larr; Kembali ke Daftar Kamar
            </a>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <h4 class="fw-bold text-dark mb-1">Tambah Kamar Baru</h4>
            <p class="text-muted small mb-4">Pilih lokasi kos tujuan lalu isi detail unit kamar</p>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.rooms.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Lokasi Kost</label>
                    <select name="kost_id" class="form-select rounded-3 py-2" required>
                        <option value="">-- Pilih Lokasi Kost --</option>
                        @foreach ($kosts as $kost)
                            <option value="{{ $kost->id }}" {{ (string) old('kost_id', $selectedKostId ?? '') === (string) $kost->id ? 'selected' : '' }}>
                                {{ $kost->name }} ({{ $kost->area }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor Kamar</label>
                    <input type="text" name="room_number" class="form-control rounded-3 py-2" value="{{ old('room_number') }}" placeholder="Contoh: K208 atau A108" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Harga per Bulan (Rp)</label>
                    <input type="number" name="price_per_month" class="form-control rounded-3 py-2" value="{{ old('price_per_month') }}" placeholder="Contoh: 1550000" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Status Kamar</label>
                    <select name="status" class="form-select rounded-3 py-2" required>
                        <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Tersedia (available)</option>
                        <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>Terisi (occupied)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tipe & Fasilitas (Deskripsi)</label>
                    <textarea name="description" rows="2" class="form-control rounded-3" placeholder="Contoh: Tipe Standard A • Lantai 1, Kasur, Lemari, AC, WiFi">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">URL Foto Kamar (Opsional)</label>
                    <input type="text" name="image" class="form-control rounded-3 py-2" value="{{ old('image') }}" placeholder="https://...">
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Kamar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection