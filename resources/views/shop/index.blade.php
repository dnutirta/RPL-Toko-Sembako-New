<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-green-600 text-white p-4 shadow">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-bold">🛒 Toko Sembako</h1>

        <div class="flex gap-3 items-center">
            <a href="/cart" class="bg-yellow-400 text-black px-4 py-2 rounded font-semibold">
                Keranjang ({{ count(session('cart', [])) }})
            </a>

            <!-- AUTH -->
            @auth
                <span class="text-sm">👤 {{ auth()->user()->name }}</span>

                <form method="POST" action="/logout">
                    @csrf
                    <button
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="/login"
                   class="bg-white text-green-700 px-3 py-2 rounded text-sm font-semibold">
                    Login
                </a>
                <a href="/register"
                   class="bg-yellow-400 text-black px-3 py-2 rounded text-sm font-semibold">
                    Daftar
                </a>
            @endguest
        </div>
    </div>
</header>

<!-- PRODUK -->
<div class="max-w-7xl mx-auto p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
@foreach($products as $product)
<div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">

    <img src="{{ $product->gambar ? asset('storage/'.$product->gambar) : 'https://via.placeholder.com/300' }}"
         class="h-40 w-full object-cover">

    <div class="p-4 space-y-2">
        <h2 class="font-bold text-lg">{{ $product->nama_produk }}</h2>

        <p class="text-green-600 font-semibold">
            Rp {{ number_format($product->harga) }}
        </p>

        <p class="text-sm text-gray-500">
            {{ $product->kategori }}
        </p>

        <!-- STOK -->
        @if($product->stok > 0)
            <p class="text-sm text-gray-700">
                Stok:
                <span class="font-semibold text-green-600">
                    {{ $product->stok }}
                </span>
            </p>
        @else
            <p class="text-sm text-red-600 font-semibold">
                Stok Habis
            </p>
        @endif

        <!-- BUTTON -->
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <button
                @if($product->stok <= 0) disabled @endif
                class="w-full mt-3 py-2 rounded font-semibold
                {{ $product->stok > 0
                    ? 'bg-green-600 hover:bg-green-700 text-white'
                    : 'bg-gray-400 text-gray-700 cursor-not-allowed' }}">
                + Keranjang
            </button>
        </form>
    </div>
</div>
@endforeach
</div>

</body>
</html>
