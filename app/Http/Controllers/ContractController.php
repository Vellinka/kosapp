<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractController extends Controller
{
    // Dashboard Admin: Ringkasan Kamar, Kontrak, dan Tagihan
    public function adminDashboard()
    {
        $contracts = Contract::with(['user', 'room.kost', 'invoices.payment'])->latest()->get();
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $totalIncome = Invoice::where('status', 'paid')->sum('amount');

        return view('admin.dashboard', compact('contracts', 'totalRooms', 'availableRooms', 'totalIncome'));
    }

    // Dashboard Penghuni: Kontrak Aktif & Tagihan
    public function penghuniDashboard()
    {
        $contracts = Contract::with(['room.kost', 'invoices.payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        $availableRooms = Room::where('status', 'available')->get();

        return view('penghuni.dashboard', compact('contracts', 'availableRooms'));
    }

    // Penghuni: Ajukan Sewa Kamar Baru
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_months' => 'required|integer|min:1|max:12',
        ]);

        $room = Room::findOrFail($request->room_id);
        if ($room->status !== 'available') {
            return back()->with('error', 'Maaf, kamar ini sudah tidak tersedia.');
        }

        $startDate = Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addMonths((int) $request->duration_months);

        Contract::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'status' => 'pending',
        ]);

        return redirect()->route('penghuni.dashboard')->with('success', 'Pengajuan sewa berhasil dikirim! Menunggu konfirmasi admin.');
    }

    // Admin: Approve Pengajuan Kontrak + Otomatis Buat Tagihan Bulan Pertama
    public function approve(Contract $contract)
    {
        $contract->update(['status' => 'active']);
        $contract->room?->update(['status' => 'occupied']);

        // Otomatis menerbitkan tagihan bulan pertama
        Invoice::create([
            'contract_id' => $contract->id,
            'month_period' => Carbon::parse($contract->start_date)->translatedFormat('F Y'),
            'amount' => $contract->room?->price_per_month ?? 0,
            'due_date' => Carbon::parse($contract->start_date)->addDays(7)->format('Y-m-d'),
            'status' => 'unpaid',
        ]);

        return back()->with('success', 'Kontrak disetujui & tagihan bulan pertama otomatis diterbitkan.');
    }

    // Penghuni: Perpanjang Kontrak (+1 Bulan)
    public function extend(Request $request, Contract $contract)
    {
        $request->validate([
            'extra_months' => 'required|integer|min:1|max:12',
        ]);

        $newEndDate = Carbon::parse($contract->end_date)->addMonths((int) $request->extra_months);
        $contract->update(['end_date' => $newEndDate->format('Y-m-d')]);

        return back()->with('success', 'Masa sewa berhasil diperpanjang hingga ' . $newEndDate->format('d M Y'));
    }

    // Penghuni / Admin: Akhiri Kontrak / Keluar Kos
    public function endContract(Contract $contract)
    {
        $contract->update(['status' => 'ended']);
        $contract->room?->update(['status' => 'available']);

        return back()->with('success', 'Kontrak telah berakhir. Status kamar kembali tersedia.');
    }

    public function requestCheckout(Contract $contract)
    {
        return $this->endContract($contract);
    }
}