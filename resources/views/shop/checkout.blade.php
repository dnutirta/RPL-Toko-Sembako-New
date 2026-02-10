@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">🧾 Checkout</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- FORM DATA PEMBELI -->
    <div class="md:col-span-2 bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold mb-4">Data Pembeli</h2>

        <form method="POST" action="{{ route('checkout.process') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="name" required
                    class="w-full border rounded px-3 py-2"
                    placeholder="Nama pembeli">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">No HP</label>
                <input type="text" name="phone" required
                    class="w-full border rounded px-3 py-2"
                    placeholder="08xxxxxxxx">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Alamat Lengkap</label>
                <textarea name="address" required
                    class="w-full border rounded px-3 py-2"
                    placeholder="Alamat pengiriman"></textarea>
            </div>

            <!-- METODE PEMBAYARAN -->
            <div class="mb-6">
                <label class="block mb-2 font-medium">Metode Pembayaran</label>
                <select name="payment_method" class="w-full border rounded px-3 py-2">
                    <option value="midtrans">Midtrans (QRIS / E-Wallet / Transfer)</option>
                    <option value="cod">COD (Bayar di Tempat)</option>
                </select>
            </div>

            <!-- ✅ SATU-SATUNYA BUTTON SUBMIT -->
            <button type="submit"
                class="bg-green-600 text-white px-6 py-2 rounded font-semibold">
                Buat Pesanan & Bayar
            </button>
        </form>
    </div>

    <!-- RINGKASAN PESANAN -->
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold mb-4">Ringkasan Pesanan</h2>

        @php $total = 0; @endphp

        @foreach(session('cart', []) as $item)
            @php
                $subtotal = $item['qty'] * $item['harga'];
                $total += $subtotal;
            @endphp

            <div class="flex justify-between mb-2">
                <span>{{ $item['nama'] }} ({{ $item['qty'] }})</span>
                <span>Rp {{ number_format($subtotal) }}</span>
            </div>
        @endforeach

        <hr class="my-3">

        <div class="flex justify-between font-bold text-lg">
            <span>Total</span>
            <span class="text-green-600">Rp {{ number_format($total) }}</span>
        </div>
    </div>

</div>
@endsection
