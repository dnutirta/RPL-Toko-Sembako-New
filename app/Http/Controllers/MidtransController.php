<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransController extends Controller
{
    /**
     * Generate Snap Token & halaman pembayaran
     */
    public function pay(Order $order)
    {
        // 🔐 Konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false; // true jika live
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id'     => 'ORDER-' . $order->id,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->buyer->name ?? 'Pembeli',
                'phone'      => $order->buyer->phone ?? '',
            ],
        ];

        // 🎟 Generate snap token
        $snapToken = Snap::getSnapToken($params);

        // 💾 Simpan token ke order
        $order->update([
            'payment_token'  => $snapToken,
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
        ]);

        return view('shop.payment', compact('snapToken', 'order'));
    }

    /**
     * Callback / Webhook Midtrans
     */
    public function callback(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');

        $notification = new Notification();

        $orderId = str_replace('ORDER-', '', $notification->order_id);
        $order = Order::findOrFail($orderId);

        $transactionStatus = $notification->transaction_status;
        $paymentType       = $notification->payment_type;

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'completed',
                'payment_method' => $paymentType,
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->update([
                'payment_status' => 'pending',
            ]);
        } else {
            $order->update([
                'payment_status' => 'failed',
            ]);
        }

        return response()->json(['message' => 'Callback received']);
    }
}
