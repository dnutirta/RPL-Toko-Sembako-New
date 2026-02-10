@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-2">
        🛒 Keranjang Belanja
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) === 0)
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-gray-600">Keranjang kamu masih kosong</p>
            <a href="/" class="mt-4 inline-block bg-green-600 text-white px-6 py-2 rounded">
                Belanja Sekarang
            </a>
        </div>
    @else

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-4 text-left">Produk</th>
                    <th class="p-4 text-center">Qty</th>
                    <th class="p-4 text-right">Harga</th>
                    <th class="p-4 text-right">Subtotal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp

                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['qty'] * $item['harga'];
                        $total += $subtotal;
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-medium">{{ $item['nama'] }}</td>
                        <td class="p-4 text-center">{{ $item['qty'] }}</td>
                        <td class="p-4 text-right">
                            Rp {{ number_format($item['harga']) }}
                        </td>
                        <td class="p-4 text-right font-semibold text-green-600">
                            Rp {{ number_format($subtotal) }}
                        </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('cart.remove', $id) }}"
                               onclick="return confirm('Hapus produk ini?')"
                               class="text-red-600 hover:text-red-800 font-semibold">
                                Hapus
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- TOTAL & ACTION -->
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
        <div class="text-2xl font-bold">
            Total:
            <span class="text-green-600">
                Rp {{ number_format($total) }}
            </span>
        </div>

        <div class="flex gap-3">
            <a href="/" class="px-5 py-2 rounded border border-gray-300 hover:bg-gray-100">
                ← Lanjut Belanja
            </a>
            <a href="{{ route('checkout') }}"
               class="px-6 py-2 rounded bg-green-600 text-white font-semibold hover:bg-green-700">
                Checkout →
            </a>
        </div>
    </div>

    @endif
</div>
@endsection
        