@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">📑 Riwayat Pembayaran</h1>

@if ($orders->isEmpty())
    <div class="bg-yellow-100 text-yellow-700 p-4 rounded">
        Belum ada transaksi.
    </div>
@else
<table class="w-full border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Order ID</th>
            <th class="border p-2">Tanggal</th>
            <th class="border p-2">Total</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
        <tr>
            <td class="border p-2">#{{ $order->id }}</td>
            <td class="border p-2">{{ $order->created_at->format('d-m-Y') }}</td>
            <td class="border p-2">Rp {{ number_format($order->total) }}</td>
            <td class="border p-2">
                <span class="px-2 py-1 rounded text-white
                    {{ $order->payment_status == 'success' ? 'bg-green-600' : 'bg-yellow-500' }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </td>
            <td class="border p-2">
                <a href="{{ route('payment.pdf', $order->id) }}"
                   class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                   📄 PDF
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection
