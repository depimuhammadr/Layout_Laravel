<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Inventaris - Landing Page</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <nav class="bg-white shadow-sm p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">SIIK <span class="text-gray-500 text-sm font-normal">| Inventaris Kantor</span></h1>
            <div class="space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Daftar</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="container mx-auto py-20 px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4">Kelola Aset Kantor Lebih Mudah & Akurat</h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8">
            Sistem Informasi Inventaris Barang untuk memantau stok, lokasi, dan kondisi peralatan kantor secara real-time.
        </p>
        <div class="flex justify-center gap-4">
            <a href="#fitur" class="bg-blue-600 text-white px-8 py-3 rounded-full font-semibold shadow-lg hover:bg-blue-700">Lihat Fitur</a>
            <a href="#tentang" class="border border-blue-600 text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-blue-50">Tentang Kami</a>
        </div>
    </header>

    <section id="fitur" class="bg-white py-16">
        <div class="container mx-auto px-4">
            <h3 class="text-3xl font-bold text-center mb-12">Fitur Utama Sistem</h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 border rounded-xl hover:shadow-md transition">
                    <div class="text-blue-600 mb-4 text-2xl">📦</div>
                    <h4 class="font-bold text-xl mb-2">Manajemen Stok</h4>
                    <p class="text-gray-600 text-sm">Input dan update data barang kantor dengan mudah dan terorganisir.</p>
                </div>
                <div class="p-6 border rounded-xl hover:shadow-md transition">
                    <div class="text-blue-600 mb-4 text-2xl">🏷️</div>
                    <h4 class="font-bold text-xl mb-2">Barcode Generator</h4>
                    <p class="text-gray-600 text-sm">Otomatisasi pembuatan label barcode untuk setiap aset baru.</p>
                </div>
                <div class="p-6 border rounded-xl hover:shadow-md transition">
                    <div class="text-blue-600 mb-4 text-2xl">📊</div>
                    <h4 class="font-bold text-xl mb-2">Laporan Rutin</h4>
                    <p class="text-gray-600 text-sm">Dapatkan laporan inventaris bulanan hanya dengan satu klik.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-800 text-white py-8 mt-20">
        <div class="container mx-auto text-center">
            <p>&copy; 2026 Pemograman 2 - Nama Mahasiswa</p>
            <p class="text-gray-400 text-sm mt-2">Dibuat menggunakan Laravel Blade & Tailwind CSS</p>
        </div>
    </footer>

</body>
</html>