<?php

namespace App\Http\Controllers\APi;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrackingController extends Controller
{
    public function track_order($invoice)
    {
        $transaction = Transaction::with('transaction_details.product')
            ->where('transaction_number', $invoice)
            ->orWhere('id', $invoice)
            ->first();

        if (! $transaction) {
            return response()->json([
                'success' => false,
                'message' => 'transaksi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'transaksi ditemukan',
            'data' => $transaction
        ]);
    }

    public function update_status(Request $request, Transaction $transaction, FonnteService $fonnte)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['dalam antrian', 'sedang dicuci', 'sedang dijemur', 'dalam pelipatan', 'siap ambil', 'selesai'])],
        ]);

        $transaction->update($validated);

        $waSent = false;

        if ($transaction->wasChanged('status')) {
            $trackingUrl = rtrim(config('services.frontend.url'), '/')
                . '/tracking-pesanan/' . $transaction->transaction_number;

            $message = "Assalamualaikum *{$transaction->name}*,\n\n"
                . "Status cucian *{$transaction->transaction_number}* sekarang: *{$transaction->status}*.\n\n"
                . "Lacak pesanan:\n{$trackingUrl}\n\n"
                . "Jazaakumullahu khoiron 🙏";

                if($request->status === 'siap ambil'){
                    $message = "Assalamualaikum *{$transaction->name}*,\n\n"
                . "Status cucian *{$transaction->transaction_number}* sekarang sudah siap diambil :)*.\n\n"
                . "Lacak pesanan:\n{$trackingUrl}\n\n"
                . "Jazaakumullahu khoiron 🙏";
                }
                if($request->status === 'selesai'){
                      $message = "Assalamualaikum *{$transaction->name}*,\n\n"
                . "Cucian anda dengan nomor transaksi *{$transaction->transaction_number}* sudah selesai :)*.\n\n"
                . "Jazaakumullahu khoiron dan semoga datang kembali :)";
                }
            $waSent = $fonnte->sendMessage($transaction->wa_number, $message);
        }

        return response()->json([
            'success' => true,
            'message' => 'status berhasil diperbarui',
            'status' => $transaction->status,
            'wa_sent' => $waSent,
        ]);
    }
}
