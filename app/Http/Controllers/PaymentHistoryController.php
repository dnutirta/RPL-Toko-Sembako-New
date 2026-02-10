<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PaymentHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('payments.history', compact('orders'));
    }

    public function pdf(Order $order)
    {
        // keamanan: hanya owner order
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load('items.product', 'user');

        $pdf = Pdf::loadView('payments.invoice-pdf', compact('order'));

        return $pdf->download('invoice-order-'.$order->id.'.pdf');
    }
}
