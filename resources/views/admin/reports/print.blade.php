<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data KosApp - {{ now()->format('d M Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
            color: #111;
            font-size: 13px;
        }
        .header-box {
            border-bottom: 2px solid #1b4d24;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
            <button onclick="window.print()" class="btn btn-success btn-sm px-4" style="background-color:#1b4d24;">
                Cetak / Simpan sebagai PDF
            </button>
        </div>

        <div class="header-box d-flex justify-content-between align-items-end">
            <div>
                <h4 class="fw-bold mb-1" style="color:#1b4d24;">KosApp — Laporan Properti & Kamar</h4>
                <div class="text-muted small">
                    {{ $selectedKost ? 'Properti: ' . $selectedKost->name . ' (' . $selectedKost->area . ')' : 'Semua Daerah & Properti Kos' }}
                </div>
            </div>
            <div class="text-end small text-muted">
                Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
            </div>
        </div>

        @if (!$selectedKost)
            <h6 class="fw-bold mb-2">Ringkasan Properti Kos</h6>
            <table class="table table-bordered table-sm mb-4">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kos</th>
                        <th>Daerah / Lokasi</th>
                        <th>Alamat</th>
                        <th>Total Kamar</th>
                        <th>Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kosts as $i => $kost)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $kost->name }}</td>
                            <td>{{ $kost->area }}</td>
                            <td>{{ $kost->address ?? '-' }}</td>
                            <td>{{ $kost->rooms_count }}</td>
                            <td>{{ $kost->available_rooms_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h6 class="fw-bold mb-2">Daftar Unit Kamar</h6>
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kos</th>
                    <th>Nomor Kamar</th>
                    <th>Harga / Bulan</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $i => $room)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $room->kost->name ?? '-' }}</td>
                        <td class="fw-semibold">{{ $room->room_number }}</td>
                        <td>Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</td>
                        <td>{{ $room->status === 'available' ? 'Tersedia' : 'Terisi' }}</td>
                        <td>{{ $room->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>