@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-4">

<h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
    🛒 Keranjang Belanja
</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(count($cart) === 0)
    <div class="bg-white p-6 rounded shadow text-gray-600">
        Keranjang masih kosong.
    </div>
@else

<div class="overflow-x-auto bg-white rounded shadow">
<table class="w-full border-collapse">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 border text-left">Produk</th>
            <th class="p-3 border text-center">Qty</th>
            <th class="p-3 border text-right">Harga</th>
            <th class="p-3 border text-right">Subtotal</th>
            <th class="p-3 border text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0; @endphp

        @foreach($cart as $id => $item)
            @php
                $subtotal = $item['qty'] * $item['harga'];
                $total += $subtotal;
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="p-3 border">
                    <div class="font-semibold">{{ $item['nama'] }}</div>
                </td>
                <td class="p-3 border text-center">
                    {{ $item['qty'] }}
                </td>
                <td class="p-3 border text-right">
                    Rp {{ number_format($item['harga']) }}
                </td>
                <td class="p-3 border text-right font-semibold">
                    Rp {{ number_format($subtotal) }}
                </td>
                <td class="p-3 border text-center">
                    <form action="{{ route('cart.remove', $id) }}" method="POST"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>

<!-- TOTAL & ACTION -->
<div class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
    <div class="text-xl font-bold">
        Total:
        <span class="text-green-600">
            Rp {{ number_format($total) }}
        </span>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('shop.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-black px-5 py-2 rounded">
            ← Belanja Lagi
        </a>

        <a href="{{ route('checkout') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold">
            Checkout →
        </a>
    </div>
</div>

@endif
</div>
@endsection
