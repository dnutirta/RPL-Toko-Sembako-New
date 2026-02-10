<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Buyer;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class ShopController extends Controller
{
    /* ===============================
     * HALAMAN PRODUK
     * =============================== */
    public function index()
    {
        return view('shop.index', [
            'products' => Product::all()
        ]);
    }

    /* ===============================
     * TAMBAH KE CART
     * =============================== */
    public function addToCart(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'nama'       => $product->nama_produk,
                'harga'      => $product->harga,
                'qty'        => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    /* ===============================
     * HALAMAN CART
     * =============================== */
    public function cart()
    {
        return view('shop.cart', [
            'cart' => session('cart', [])
        ]);
    }

    /* ===============================
     * HAPUS ITEM CART
     * =============================== */
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }

    /* ===============================
     * HALAMAN CHECKOUT
     * =============================== */
    public function checkout()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (!session()->has('cart') || count(session('cart')) === 0) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        return view('shop.checkout');
    }

    /* ===============================
     * PROSES CHECKOUT + MIDTRANS
     * =============================== */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        if (!session()->has('cart') || count(session('cart')) === 0) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        // $products->decrement('stok');

        /* ===============================
         * 1️⃣ BUYER
         * =============================== */
        $buyer = Buyer::create([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        /* ===============================
         * 2️⃣ ORDER
         * =============================== */
       $order = Order::create([
            'user_id' => auth()->id(),   // ⬅️ INI KUNCI
            'buyer_id' => $buyer->id,
            'tanggal' => now(),
            'status' => 'pending',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'total' => 0,
        ]);


        /* ===============================
         * 3️⃣ ORDER ITEMS + TOTAL
         * =============================== */
        $total = 0;

        foreach (session('cart') as $productId => $item) {
            $subtotal = $item['qty'] * $item['harga'];

            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $productId,
                'qty'          => $item['qty'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $subtotal,
            ]);

            $total += $subtotal;
        }

        $order->update([
            'total' => $total
        ]);

        if ($total <= 0) {
            return back()->with('error', 'Total pembayaran tidak valid');
        }

        /* ===============================
         * 4️⃣ ITEM DETAILS (MIDTRANS)
         * =============================== */
        $itemDetails = [];

        foreach (session('cart') as $productId => $item) {
            $itemDetails[] = [
                'id'       => (string) $productId,
                'price'    => (int) $item['harga'],
                'quantity' => (int) $item['qty'],
                'name'     => $item['nama'],
            ];
        }

        /* ===============================
         * 5️⃣ MIDTRANS CONFIG
         * =============================== */
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(), // Tambahkan time agar ID selalu unik
                'gross_amount' => (int)$total,
            ],
            'item_details' => $itemDetails, // Variabel yang sudah diperbaiki sebelumnya
            'customer_details' => [
                'first_name' => $buyer->name,
                'email' => $buyer->email,
                'phone' => $buyer->phone,
            ],
        ];

        try {
            // 2. DAPATKAN SNAP TOKEN
            $snapToken = Snap::getSnapToken($params);
            
            // Kirim token ke view checkout
            return view('shop.payment', compact('snapToken', 'order'));
        } catch (\Exception $e) {
            // Jika masih error, ini akan menampilkan pesan error yang lebih detail
            //return "Terjadi kesalahan di Midtrans: " . $e->getMessage();

        }

        /* ===============================
         * 6️⃣ PAYMENT PAGE
         * =============================== */
        return view('payment.payment', [
            'order' => $order,
            'snapToken' => $snapToken
        ]);

    }
}
