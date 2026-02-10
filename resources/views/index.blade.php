<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sembako</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <!-- HEADER -->
    <header class="bg-green-600 text-white p-4 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
            <h1 class="text-2xl font-bold">🛒 Toko Sembako</h1>

            <input
                type="text"
                placeholder="Cari beras, minyak, gula..."
                class="w-1/2 px-4 py-2 rounded text-black focus:outline-none"
            >

            <button class="bg-yellow-400 text-black px-4 py-2 rounded font-semibold">
                Keranjang
            </button>
        </div>
    </header>

    <!-- CONTENT (NANTI PRODUK DI SINI) -->
    <main class="max-w-7xl mx-auto mt-8">
        {{-- Grid produk --}}
    </main>

    <!-- FOOTER -->
    <footer class="bg-white mt-10 p-4 text-center text-gray-500">
        © {{ date('Y') }} Toko Sembako
    </footer>

</body>
</html>
