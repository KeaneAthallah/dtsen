<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DTSEN') }} - Sulawesi Tengah</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 flex flex-col">
        <!-- Header -->
        <header class="py-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                        <div
                            class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-xl font-bold text-white">DTSEN</h1>
                            <p class="text-xs text-blue-100">Sulawesi Tengah</p>
                        </div>
                    </a>

                    <!-- Back to Home Link -->
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center px-4 py-2 text-sm text-white hover:text-blue-100 transition group">
                        <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span class="hidden sm:inline">Kembali ke Beranda</span>
                        <span class="sm:hidden">Beranda</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                    <!-- Copyright -->
                    <p class="text-sm text-blue-100 text-center sm:text-left">
                        &copy; {{ date('Y') }} DTSEN Sulawesi Tengah. Hak Cipta Dilindungi.
                    </p>

                    <!-- Links -->
                    <div class="flex items-center space-x-6 text-sm text-blue-100">
                        <a href="#" class="hover:text-white transition">Bantuan</a>
                        <span class="text-blue-400">•</span>
                        <a href="#" class="hover:text-white transition">Kontak</a>
                        <span class="text-blue-400">•</span>
                        <a href="#" class="hover:text-white transition">Privasi</a>
                    </div>
                </div>

                <!-- Support Info -->
                <div class="mt-6 bg-blue-800 bg-opacity-50 backdrop-blur-sm rounded-xl p-4 border border-blue-400">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-200 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm text-blue-100">
                                <strong class="text-white">Butuh bantuan?</strong> Hubungi tim support kami di
                                <a href="mailto:support@dtsen-sulteng.go.id"
                                    class="underline hover:text-white transition">support@dtsen-sulteng.go.id</a>
                                atau telepon <a href="tel:+62451123456"
                                    class="underline hover:text-white transition">(0451) 123-456</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Background Pattern (Optional decoration) -->
    <div class="fixed inset-0 pointer-events-none opacity-10" style="z-index: 0;">
        <div class="absolute inset-0"
            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;">
        </div>
    </div>
</body>

</html>
