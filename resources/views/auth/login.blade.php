<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pembeli - Toko Sembako</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- HEADER -->
<header class="bg-green-600 text-white shadow">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <a href="/" class="text-2xl font-bold">🛒 Toko Sembako</a>
        <div class="flex gap-4">
            <a href="/cart" class="bg-yellow-400 text-black px-4 py-2 rounded">
                Keranjang ({{ count(session('cart', [])) }})
            </a>
            <a href="/register" class="underline">Daftar</a>
        </div>
    </div>
</header>

<!-- LOGIN CARD -->
<div class="flex items-center justify-center mt-16 px-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8">

        <h2 class="text-2xl font-bold text-center mb-6">
            🔐 Login Admin  
        </h2>

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-semibold mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-green-300"
                    placeholder="contoh@email.com">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="block text-sm font-semibold mb-1">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-green-300"
                    placeholder="••••••••">
            </div>

            <!-- BUTTON -->
            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded font-semibold transition">
                Login
            </button>
        </form>

        <!-- REGISTER LINK -->
        <p class="text-center text-sm text-gray-600 mt-4">
            Belum punya akun?
            <a href="/register" class="text-green-600 font-semibold hover:underline">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>

</body>
</html>
