@extends('layouts.app')

@section('content')
@php
    $rawRoomImage = (string) ($room->image ?? '');
    $currentRoomImage = '';
    if (\Illuminate\Support\Str::startsWith($rawRoomImage, ['data:image/', 'http://', 'https://'])) {
        $currentRoomImage = $rawRoomImage;
    } elseif ($rawRoomImage !== '') {
        $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $rawRoomImage), '/');
        if (file_exists(public_path('storage/' . $cleanPath))) {
            $currentRoomImage = asset('storage/' . $cleanPath);
        } elseif (file_exists(public_path($cleanPath))) {
            $currentRoomImage = asset($cleanPath);
        }
    }
@endphp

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

            <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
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
                    <label class="form-label fw-semibold small">Upload Foto Kamar Baru (Opsional)</label>
                    <input type="file"
                           name="image"
                           class="form-control rounded-3 py-2"
                           accept="image/jpg,image/jpeg,image/png,image/webp"
                           onchange="previewEditRoomImage(event)">
                    <div class="form-text small">Biarkan kosong jika tidak ingin mengganti foto kamar saat ini (JPG/PNG/WEBP, maks. 2 MB).</div>

                    <div id="editRoomPreviewWrapper" class="mt-3 {{ $currentRoomImage ? '' : 'd-none' }}">
                        <div class="small text-muted mb-1">Foto Kamar:</div>
                        <img id="editRoomPreviewImg"
                             src="{{ $currentRoomImage }}"
                             alt="Foto Kamar {{ $room->room_number }}"
                             class="rounded-3 border shadow-sm"
                             style="max-height: 180px; object-fit: cover;">
                    </div>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function previewEditRoomImage(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('editRoomPreviewWrapper');
        const img = document.getElementById('editRoomPreviewImg');

        if (file) {
            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        }
    }
</script>
@endsection