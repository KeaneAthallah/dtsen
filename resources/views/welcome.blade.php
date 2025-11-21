<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DTSEN - Data Tunggal Sosial dan Ekonomi Nasional</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50">
    <!-- Header Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Brand -->
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">DTSEN</h1>
                        <p class="text-xs text-gray-600">Sulawesi Tengah</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="text-gray-700 hover:text-blue-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 text-gray-700 hover:text-blue-600 transition font-medium">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium shadow-sm">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden py-4 border-t">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Data Tunggal Sosial dan Ekonomi Nasional</h2>
                <p class="text-xl md:text-2xl mb-4 text-blue-100">Provinsi Sulawesi Tengah</p>
                <p class="text-lg text-blue-100 max-w-3xl mx-auto mb-8">
                    Sistem informasi terintegrasi untuk pengelolaan data sosial dan ekonomi masyarakat Sulawesi Tengah
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}"
                        class="px-8 py-4 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition shadow-lg">
                        Mulai Sekarang
                    </a>
                    <a href="#tentang"
                        class="px-8 py-4 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-800 transition border-2 border-blue-500">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">Tentang DTSEN</h3>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    DTSEN adalah sistem data tunggal yang mengintegrasikan informasi sosial dan ekonomi masyarakat
                    untuk mendukung perencanaan pembangunan yang lebih tepat sasaran di Sulawesi Tengah.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <div class="text-center p-6 rounded-xl bg-blue-50 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Data Kependudukan</h4>
                    <p class="text-gray-600">Informasi lengkap mengenai demografi dan kependudukan masyarakat Sulawesi
                        Tengah</p>
                </div>

                <div class="text-center p-6 rounded-xl bg-green-50 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Data Ekonomi</h4>
                    <p class="text-gray-600">Pemantauan kondisi ekonomi, kesejahteraan, dan potensi pengembangan ekonomi
                    </p>
                </div>

                <div class="text-center p-6 rounded-xl bg-purple-50 hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Data Sosial</h4>
                    <p class="text-gray-600">Informasi kesehatan, pendidikan, dan kesejahteraan sosial masyarakat</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">Fitur Utama</h3>
                <p class="text-lg text-gray-600">Kemudahan akses dan pengelolaan data yang terintegrasi</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Aman & Terpercaya</h4>
                    <p class="text-sm text-gray-600">Data terenkripsi dan dilindungi dengan standar keamanan tinggi</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Akses Cepat</h4>
                    <p class="text-sm text-gray-600">Sistem responsif dengan performa tinggi untuk akses data real-time
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Visualisasi Data</h4>
                    <p class="text-sm text-gray-600">Dashboard interaktif dengan grafik dan laporan yang mudah dipahami
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Kolaboratif</h4>
                    <p class="text-sm text-gray-600">Koordinasi antar instansi untuk pengelolaan data yang lebih baik
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Coverage Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">Cakupan Wilayah</h3>
                <p class="text-lg text-gray-600">Melayani seluruh kabupaten/kota di Sulawesi Tengah</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kota Palu</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Donggala</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Sigi</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Parigi Moutong</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Poso</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Tojo Una-Una</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Morowali</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Morowali Utara</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Banggai</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Banggai Kepulauan</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Banggai Laut</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Tolitoli</p>
                </div>
                <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-400 hover:shadow-md transition">
                    <p class="font-medium text-gray-900">Kabupaten Buol</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h3 class="text-3xl font-bold mb-4">Siap Menggunakan DTSEN?</h3>
            <p class="text-xl mb-8 text-blue-100">
                Daftar sekarang dan mulai mengelola data sosial dan ekonomi dengan lebih efisien
            </p>
            <a href="{{ route('register') }}"
                class="inline-block px-8 py-4 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition shadow-lg">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <span class="font-bold text-white text-lg">DTSEN</span>
                    </div>
                    <p class="text-sm">
                        Sistem Data Tunggal Sosial dan Ekonomi Nasional untuk Provinsi Sulawesi Tengah
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold text-white mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#tentang" class="hover:text-white transition">Tentang DTSEN</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Provinsi Sulawesi Tengah</li>
                        <li>Email: info@dtsen-sulteng.go.id</li>
                        <li>Telp: (0451) 123456</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                <p>&copy; 2024 DTSEN Sulawesi Tengah. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
</body>

</html>
