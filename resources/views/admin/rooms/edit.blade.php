@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Edit Kamar {{ $room->room_number }}</h4>
                <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga per Bulan (Rp)</label>
                        <input type="number" name="price_per_month" class="form-control" value="{{ $room->price_per_month }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="occupied" {{ $room->status === 'occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Fasilitas</label>
                        <textarea name="description" class="form-control" rows="3">{{ $room->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Kamar (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-dark">Update Kamar</button>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection