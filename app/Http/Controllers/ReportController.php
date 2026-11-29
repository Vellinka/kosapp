<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function exportExcel(Request $request)
    {
        $kostId = $request->query('kost_id');
        $selectedKost = $kostId ? Kost::find($kostId) : null;

        $rooms = Room::with('kost')
            ->when($kostId, fn ($q) => $q->where('kost_id', $kostId))
            ->orderBy('kost_id')
            ->orderBy('room_number')
            ->get();

        $filename = 'laporan-kosapp-' . now()->format('Ymd-His') . '.xls';

        return response()->streamDownload(function () use ($rooms, $selectedKost) {
            echo '<table border="1">';
            echo '<thead>';
            echo '<tr><th colspan="6" style="font-size:14px;font-weight:bold;">LAPORAN DATA PROPERTI & KAMAR KOSAPP' . ($selectedKost ? ' - ' . e($selectedKost->name) : '') . '</th></tr>';
            echo '<tr style="background-color:#1b4d24;color:#ffffff;">';
            echo '<th>No</th>';
            echo '<th>Nama Kos</th>';
            echo '<th>Daerah / Lokasi</th>';
            echo '<th>Nomor Kamar</th>';
            echo '<th>Harga per Bulan</th>';
            echo '<th>Status</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ($rooms as $index => $room) {
                $statusLabel = $room->status === 'available' ? 'Tersedia' : 'Terisi';
                echo '<tr>';
                echo '<td>' . ($index + 1) . '</td>';
                echo '<td>' . e($room->kost->name ?? '-') . '</td>';
                echo '<td>' . e($room->kost->area ?? '-') . '</td>';
                echo '<td>' . e($room->room_number) . '</td>';
                echo '<td>Rp ' . number_format($room->price_per_month, 0, ',', '.') . '</td>';
                echo '<td>' . $statusLabel . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function printPdf(Request $request)
    {
        $kostId = $request->query('kost_id');
        $selectedKost = $kostId ? Kost::find($kostId) : null;

        $kosts = Kost::withCount([
            'rooms',
            'rooms as available_rooms_count' => fn ($q) => $q->where('status', 'available'),
        ])->get();

        $rooms = Room::with('kost')
            ->when($kostId, fn ($q) => $q->where('kost_id', $kostId))
            ->orderBy('kost_id')
            ->orderBy('room_number')
            ->get();

        return view('admin.reports.print', compact('kosts', 'rooms', 'selectedKost'));
    }
}