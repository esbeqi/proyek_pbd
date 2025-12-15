<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyek PBD - Landing Page</title>

    <!-- Tailwind CDN (langsung jalan tanpa build) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Hero Section -->
    <section class="h-screen flex flex-col justify-center items-center text-center px-4">
        
        <h1 class="text-5xl font-bold mb-4 text-gray-900">
            Selamat Datang di Sistem Manajemen Pengadaan & Penjualan
        </h1>

        <p class="text-lg text-gray-600 mb-8 max-w-2xl">
            Sistem ini membantu Anda mengelola data barang, pengadaan, penerimaan, penjualan, hingga laporan —
            semuanya dalam satu platform.
        </p>

        <div class="flex gap-4">
            <a href="{{ route('login') }}"
               class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                Login
            </a>

            <a href="#fitur"
               class="px-6 py-3 bg-gray-700 hover:bg-gray-800 text-white rounded-lg shadow">
                Lihat Fitur
            </a>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">Fitur Sistem</h2>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="p-6 bg-gray-100 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-2">Pengadaan</h3>
                    <p>Kelola proses pembelian barang dari vendor secara lengkap dan akurat.</p>
                </div>

                <div class="p-6 bg-gray-100 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-2">Penerimaan Barang</h3>
                    <p>Mencatat barang masuk, retur, dan detail penerimaan barang.</p>
                </div>

                <div class="p-6 bg-gray-100 rounded-xl shadow">
                    <h3 class="text-xl font-semibold mb-2">Penjualan</h3>
                    <p>Melakukan transaksi penjualan lengkap dengan margin dan kartu stok.</p>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-gray-900 text-gray-300 text-center mt-12">
        <p>© {{ date('Y') }} Sistem Manajemen Pengadaan & Penjualan. All rights reserved.</p>
    </footer>

</body>
</html>
