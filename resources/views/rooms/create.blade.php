@extends('layouts.app')

@section('content')
@php
    $activeKostId = old('kost_id', $selectedKostId ?? '');
@endphp

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <a href="{{ route('admin.rooms.index', $activeKostId ? ['kost_id' => $activeKostId] : []) }}"
               class="text-decoration-none small fw-semibold"
               style="color: #1b4d24;">
                &larr; Kembali ke Daftar Kamar
            </a>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <h4 class="fw-bold text-dark mb-1">Tambah Kamar Baru</h4>
            <p class="text-muted small mb-4">
                @if (isset($selectedKost) && $selectedKost)
                    Menambahkan unit kamar untuk <strong>{{ $selectedKost->name }}</strong> ({{ $selectedKost->area }})
                @else
                    Pilih lokasi kos tujuan lalu isi detail unit kamar
                @endif
            </p>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if (isset($selectedKost) && $selectedKost)
                    <input type="hidden" name="kost_id" value="{{ $selectedKost->id }}">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lokasi Kost</label>
                        <div class="form-control rounded-3 py-2 bg-light text-dark fw-semibold">
                            {{ $selectedKost->name }} ({{ $selectedKost->area }})
                        </div>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lokasi Kost</label>
                        <select name="kost_id" class="form-select rounded-3 py-2" required>
                            <option value="">-- Pilih Lokasi Kost --</option>
                            @foreach ($kosts as $kost)
                                <option value="{{ $kost->id }}" {{ (string) $activeKostId === (string) $kost->id ? 'selected' : '' }}>
                                    {{ $kost->name }} ({{ $kost->area }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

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
                    <label class="form-label fw-semibold small">Upload Foto Kamar (Opsional)</label>
                    <input type="file"
                           name="image"
                           class="form-control rounded-3 py-2"
                           accept="image/jpg,image/jpeg,image/png,image/webp"
                           onchange="previewCreateRoomImage(event)">
                    <div class="form-text small">Format JPG, PNG, atau WEBP maksimal 2 MB. Kosongkan jika ingin memakai foto default.</div>

                    <div id="createRoomPreviewWrapper" class="mt-3 d-none">
                        <img id="createRoomPreviewImg" src="" alt="Preview Foto Kamar" class="rounded-3 border shadow-sm" style="max-height: 180px; object-fit: cover;">
                    </div>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Kamar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function previewCreateRoomImage(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('createRoomPreviewWrapper');
        const img = document.getElementById('createRoomPreviewImg');

        if (file) {
            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        } else {
            img.src = '';
            wrapper.classList.add('d-none');
        }
    }
</script>
@endsection