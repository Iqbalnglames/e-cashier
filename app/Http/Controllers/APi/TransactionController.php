<?php

namespace App\Http\Controllers\APi;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\FonnteService;
use App\Services\TransactionNumber;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['transaction_details.product'])
            ->get();
        $products = Product::all();
        return response()->json([
            'status' => 'success',
            'message' => 'data transaksi',
            'transaksi' => $transactions,
            'produk' => $products
        ]);
    }

    public function store(Request $request, FonnteService $fonnte)
    {

        $request->validate([
            'name' => 'required',
            'wa_number' => 'required|numeric',
            'total_price' => 'required|numeric',
            'total_profit' => 'required|numeric',
            'notes' => 'nullable',
            'payment_status' => 'required',
            'payment_method' => 'nullable',
            'cart_items' => 'required',
        ]);

        $transaction = Transaction::create([
            'transaction_date' => now(),
            'transaction_number' => TransactionNumber::generate(),
            'notes' => $request->notes,
            'name' => $request->name,
            'wa_number' => $request->wa_number,
            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
            'total_price' => $request->total_price,
            'total_profit' => $request->total_profit,
            'status' => 'dalam antrian',
        ]);

        $cart_items = json_decode($request->cart_items);

        $details = [];
        foreach ($cart_items as $item) {
            $details[] = [
                'transaction_id' => $transaction->id,
                'product_id' => $item->id,
                'quantity' => $item->quantity,
            ];
        }

        $transaction->transaction_details()->createMany($details);

        try {
            $trackingUrl = rtrim(config('services.frontend.url'), '/')
                . '/tracking-pesanan/' . $transaction->transaction_number;

            $total = number_format($transaction->total_price, 0, ',', '.');

            $message = "Assalamualaikum *{$transaction->name}*,\n\n"
                . "Cucian kamu berhasil masuk antrian cucian.\n"
                . "No. Pesanan: *{$transaction->transaction_number}*\n"
                . "Total: Rp {$total}\n"
                . "Status Pembayaran: {$transaction->payment_status}\n"
                . "Metode Pembayaran: {$transaction->payment_method}\n"
                . "Status: {$transaction->status}\n\n"
                . "Lacak pesanan:\n{$trackingUrl}\n\n"
                . "Jazaakumullahu khoiron 🙏";

            $fonnte->sendMessage($transaction->wa_number, $message);
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'pesanan berhasil tersimpan',
            'success' => true,
            'transaction' => $transaction->transaction_number,
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {

        // $request->validate([
        //     'total_price' => 'required|numeric',
        //     'total_profit' => 'required|numeric',
        //     'notes' => 'nullable',
        //     'payment_status' => 'required',
        //     'payment_method' => 'nullable',
        //     'cart_items' => 'required',
        //     'isMember' => 'nullable',
        // ]);

        $transaction->update([
            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
        ]);

        return response()->json([
            'message' => 'pesanan berhasil terbayar',
            'success' => true,
        ]);
    }

    public function history()
    {
        $transactions = Transaction::with('transaction_details.product')->paginate(20);
        return response()->json([
            'message' => 'data riwayat transaksi',
            'success' => true,
            'data' => $transactions,
        ]);
    }
}
