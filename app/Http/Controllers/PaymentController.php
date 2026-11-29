<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Penghuni: Upload Bukti Pembayaran
    public function store(Request $request, Invoice $invoice)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'note' => 'nullable|string|max:255',
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'invoice_id' => $invoice->id,
            'proof_image' => $path,
            'payment_date' => now()->format('Y-m-d'),
            'note' => $request->note,
        ]);

        $invoice->update(['status' => 'pending_verification']);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    // Admin: Konfirmasi / Verifikasi Bukti Bayar
    public function verify(Invoice $invoice)
    {
        $invoice->update(['status' => 'paid']);

        return back()->with('success', 'Pembayaran diverifikasi! Tagihan dinyatakan LUNAS.');
    }
}