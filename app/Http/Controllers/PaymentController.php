<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Dipanggil ketika payment berhasil
     */
    public function success(Request $request)
    {
        DB::transaction(function () use ($request) {

            $order = Order::with('items.product')
                ->where('id', $request->order_id)
                ->where('buyer_id', Auth::id())
                ->firstOrFail();

            // ⛔ cegah double proses
            if ($order->payment_status === 'success') {
                return;
            }

            // 1️⃣ simpan payment
            Payment::create([
                'order_id' => $order->id,
                'method'   => 'midtrans',
                'status'   => 'success',
                'amount'   => $order->total,
            ]);

            // 2️⃣ update order
            $order->update([
                'status' => 'paid',
                'payment_status' => 'success',
            ]);

            // 3️⃣ kurangi stok
            foreach ($order->items as $item) {
                $item->product->decrement('stock', $item->qty);
            }

            // 4️⃣ kosongkan cart
            session()->forget('cart');
        });

        return redirect()
            ->route('history.index')
            ->with('success', 'Pembayaran berhasil');
    }

    /**
     * RIWAYAT PEMBELIAN (UI)
     */
    public function history()
    {
        $orders = Order::with('items.product')
            ->where('buyer_id', Auth::id())
            ->where('payment_status', 'success')
            ->latest()
            ->get();

        return view('history.index', compact('orders'));
    }

    /**
     * PDF INVOICE
     */
    public function pdf(Order $order)
    {
        abort_if($order->buyer_id !== Auth::id(), 403);

        $order->load('items.product', 'buyer');

        $pdf = Pdf::loadView('history.pdf', compact('order'));

        return $pdf->download('invoice-'.$order->id.'.pdf');
    }
}
