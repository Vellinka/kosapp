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
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'note' => 'nullable|string|max:255',
        ]);

        $proofData = $this->encodeProofImage($request->file('proof_image'));

        Payment::create([
            'invoice_id' => $invoice->id,
            'proof_image' => $proofData,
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

    /**
     * Kompres dan konversi foto bukti pembayaran ke Base64 Data URI agar permanen di database Aiven
     */
    private function encodeProofImage($file): string
    {
        $mime = $file->getMimeType();
        $rawContent = file_get_contents($file->getRealPath());

        if (function_exists('imagecreatefromstring')) {
            $srcImage = @imagecreatefromstring($rawContent);
            if ($srcImage !== false) {
                $origW = imagesx($srcImage);
                $origH = imagesy($srcImage);
                $maxW = 900;

                if ($origW > $maxW) {
                    $newW = $maxW;
                    $newH = (int) round(($origH / $origW) * $maxW);
                    $resized = imagecreatetruecolor($newW, $newH);
                    imagecopyresampled($resized, $srcImage, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($srcImage);
                    $srcImage = $resized;
                }

                ob_start();
                imagejpeg($srcImage, null, 80);
                $compressed = ob_get_clean();
                imagedestroy($srcImage);

                return 'data:image/jpeg;base64,' . base64_encode($compressed);
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($rawContent);
    }
}