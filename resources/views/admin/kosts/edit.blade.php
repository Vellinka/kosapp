@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <a href="{{ route('admin.kosts.index') }}" class="text-decoration-none small fw-semibold" style="color: #1b4d24;">
                &larr; Kembali ke Daftar Kos
            </a>
        </div>

        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white">
            <h4 class="fw-bold text-dark mb-1">Edit Lokasi & Properti Kos</h4>
            <p class="text-muted small mb-4">Perbarui kota, titik lokasi, atau fasilitas properti {{ $kost->name }}</p>

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.kosts.update', $kost) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kos</label>
                    <input type="text" name="name" class="form-control rounded-3 py-2" value="{{ old('name', $kost->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Daerah Utama (Kota)</label>
                    <select name="region" id="region-select" class="form-select rounded-3 py-2" required>
                        <option value="">-- Pilih Kota --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Area / Titik Lokasi Kost</label>
                    <select name="sublocation" id="sublocation-select" class="form-select rounded-3 py-2" required>
                        <option value="">-- Pilih Titik Lokasi --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="form-control rounded-3">{{ old('address', $kost->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small d-block mb-2">Fasilitas Kos (Centang yang tersedia)</label>
                    @php
                        $checkedFacilities = old('facilities', $selectedFacilities ?? []);
                    @endphp
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="row g-2">
                            @foreach ($facilitiesList as $idx => $facility)
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="facilities[]"
                                               value="{{ $facility }}"
                                               id="facility_edit_{{ $idx }}"
                                               {{ in_array($facility, $checkedFacilities) ? 'checked' : '' }}>
                                        <label class="form-check-label small d-inline-flex align-items-center gap-2" for="facility_edit_{{ $idx }}">
                                            <i class="bi {{ \App\Http\Controllers\KostController::getFacilityIcon($facility) }}" style="color: #1b4d24;"></i>
                                            <span>{{ $facility }}</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Upload Foto Properti Baru (Opsional)</label>
                    <input type="file" name="image" class="form-control rounded-3 py-2" accept="image/jpg,image/jpeg,image/png,image/webp">
                    <div class="form-text small">Biarkan kosong jika tidak ingin mengganti foto properti saat ini.</div>
                </div>

                <button type="submit" class="btn-kos-solid w-100 py-2 border-0">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const JAVA_LOCATIONS = {
        "Bogor": [
            "Dramaga, Bogor",
            "Babakan, Bogor",
            "Cibinong, Bogor",
            "Bogor Tengah / Baranangsiang",
            "Bogor Utara / Tanah Sareal",
            "Sentul, Bogor",
            "Bojong Gede, Bogor"
        ],
        "Tangerang": [
            "Tangerang Kota",
            "Kunciran, Tangerang",
            "Cipondoh, Tangerang",
            "Karawaci, Tangerang",
            "BSD Serpong, Tangerang Selatan",
            "Bintaro, Tangerang Selatan",
            "Ciputat, Tangerang Selatan",
            "Alam Sutera, Tangerang"
        ],
        "Jakarta": [
            "Setiabudi, Jakarta Selatan",
            "Tebet, Jakarta Selatan",
            "Kemang, Jakarta Selatan",
            "Grogol, Jakarta Barat",
            "Palmerah / Kemanggisan, Jakarta Barat",
            "Menteng / Tanah Abang, Jakarta Pusat",
            "Kelapa Gading, Jakarta Utara",
            "Rawamangun, Jakarta Timur"
        ],
        "Depok": [
            "Margonda, Depok",
            "Kukusan / Beji, Depok",
            "Kelapa Dua, Depok",
            "Cinere, Depok",
            "Sawangan, Depok"
        ],
        "Bekasi": [
            "Bekasi Barat / Kranji",
            "Bekasi Selatan / Summarecon",
            "Cikarang Utara / Jababeka",
            "Tambun Selatan, Bekasi",
            "Jatiwaringin / Pondok Gede"
        ],
        "Bandung": [
            "Dago, Bandung",
            "Dipatiukur, Bandung",
            "Setiabudi / Gegerkalong, Bandung",
            "Bojongsoang / Telkom, Bandung",
            "Jatinangor, Sumedang - Bandung",
            "Buah Batu, Bandung",
            "Cimahi, Bandung"
        ],
        "Semarang": [
            "Tembalang, Semarang",
            "Banyumanik, Semarang",
            "Sekaran / Gunungpati, Semarang",
            "Simpang Lima / Semarang Tengah",
            "Pedurungan, Semarang"
        ],
        "Yogyakarta": [
            "Pogung / Sinduadi, Sleman",
            "Depok / Seturan, Sleman",
            "Gejayan / Condongcatur, Sleman",
            "Malioboro / Gondokusuman, Kota Yogyakarta",
            "Kasihan / Tamantirto, Bantul"
        ],
        "Surakarta": [
            "Jebres / Kentingan, Surakarta",
            "Laweyan, Surakarta",
            "Banjarsari, Surakarta",
            "Kartasura, Sukoharjo - Solo"
        ],
        "Malang": [
            "Lowokwaru / Dinoyo, Malang",
            "Soekarno Hatta, Malang",
            "Sumbersari / Klojen, Malang",
            "Blimbing, Malang",
            "Dau, Kabupaten Malang"
        ],
        "Surabaya": [
            "Gubeng / Airlangga, Surabaya",
            "Sukolilo / Keputih, Surabaya",
            "Mulyorejo, Surabaya",
            "Wonokromo / Ketintang, Surabaya",
            "Rungkut, Surabaya"
        ],
        "Sidoarjo": [
            "Waru, Sidoarjo",
            "Taman / Sepanjang, Sidoarjo",
            "Sidoarjo Kota",
            "Buduran, Sidoarjo"
        ]
    };

    const regionSelect = document.getElementById('region-select');
    const sublocationSelect = document.getElementById('sublocation-select');

    const initialRegion = @json(old('region', $parsed['region'] ?? 'Bogor'));
    const initialSublocation = @json(old('sublocation', $parsed['sublocation'] ?? ''));

    function populateRegions() {
        regionSelect.innerHTML = '<option value="">-- Pilih Kota --</option>';

        if (initialRegion && !JAVA_LOCATIONS[initialRegion]) {
            const customReg = document.createElement('option');
            customReg.value = initialRegion;
            customReg.textContent = initialRegion;
            customReg.selected = true;
            regionSelect.appendChild(customReg);
        }

        Object.keys(JAVA_LOCATIONS).forEach(region => {
            const option = document.createElement('option');
            option.value = region;
            option.textContent = region;
            if (region === initialRegion) {
                option.selected = true;
            }
            regionSelect.appendChild(option);
        });
    }

    function populateSublocations(region, selectedSub = '') {
        sublocationSelect.innerHTML = '<option value="">-- Pilih Titik Lokasi --</option>';
        const spots = JAVA_LOCATIONS[region] || [];

        if (selectedSub && !spots.includes(selectedSub)) {
            const customOption = document.createElement('option');
            customOption.value = selectedSub;
            customOption.textContent = selectedSub;
            customOption.selected = true;
            sublocationSelect.appendChild(customOption);
        }

        spots.forEach(spot => {
            const option = document.createElement('option');
            option.value = spot;
            option.textContent = spot;
            if (spot === selectedSub) {
                option.selected = true;
            }
            sublocationSelect.appendChild(option);
        });
    }

    regionSelect.addEventListener('change', function () {
        populateSublocations(this.value, '');
    });

    populateRegions();
    populateSublocations(regionSelect.value, initialSublocation);
</script>
@endsection