<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Admin: Buat Tagihan Bulanan untuk Kontrak yang Aktif
    public function store(Request $request, Contract $contract)
    {
        $request->validate([
            'month_period' => 'required|string|max:50',
            'due_date' => 'required|date',
        ]);

        Invoice::create([
            'contract_id' => $contract->id,
            'month_period' => $request->month_period,
            'amount' => $contract->room->price_per_month,
            'due_date' => Carbon::parse($request->due_date)->format('Y-m-d'),
            'status' => 'unpaid',
        ]);

        return back()->with('success', 'Tagihan periode ' . $request->month_period . ' berhasil diterbitkan.');
    }
}