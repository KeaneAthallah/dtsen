<x-app-layout>
    @section('page-title', 'Dashboard')

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
                    <p class="text-blue-100">Sistem Data Tunggal Sosial dan Ekonomi Nasional - Sulawesi Tengah</p>
                </div>
                <div class="hidden md:block">
                    <svg class="w-24 h-24 text-blue-400 opacity-50" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 - Total Penduduk -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Penduduk</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($totalPenduduk, 0, ',', '.') }}
                        </h3>
                        <p class="text-xs text-green-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z"
                                    clip-rule="evenodd" />
                            </svg>
                            Data Terkini
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2 - Total Keluarga -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Keluarga</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($totalKeluarga, 0, ',', '.') }}
                        </h3>
                        <p class="text-xs text-green-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z"
                                    clip-rule="evenodd" />
                            </svg>
                            Berdasarkan NKK
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3 - Kabupaten/Kota -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Kabupaten/Kota</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $totalKabupaten }}</h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Wilayah Terdaftar
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4 - Data Terupdate -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Data Terupdate</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($dataTerupdate, 0, ',', '.') }}
                        </h3>
                        <p class="text-xs text-blue-600 mt-2">
                            Hari ini
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Peta Sulawesi Tengah</h2>
                        <p class="text-sm text-gray-600 mt-1">Distribusi data per kabupaten/kota</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Export
                        </button>
                    </div>
                </div>
            </div>

            <!-- Leaflet Map Container -->
            <div id="map" class="w-full" style="height: 600px;"></div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Activity Log -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    @forelse($recentActivities as $datetime => $activities)
                        @php
                            $activity = $activities->first();
                            $count = $activities->count();
                            $colors = ['blue', 'green', 'purple', 'orange'];
                            $color = $colors[$loop->index % 4];
                        @endphp
                        <div class="flex items-start space-x-3 pb-4 border-b border-gray-100">
                            <div class="w-2 h-2 bg-{{ $color }}-600 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-900 font-medium">
                                    {{ $count }} data diperbarui di {{ $activity->kabupaten }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">{{ $activity->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada aktivitas terbaru</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            {{-- <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 gap-4">
                    <button
                        class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition group">
                        <svg class="w-8 h-8 text-gray-600 group-hover:text-blue-600 mx-auto mb-2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <p class="text-sm font-medium text-gray-700 group-hover:text-blue-600">Tambah Data</p>
                    </button>
                    <button
                        class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition group">
                        <svg class="w-8 h-8 text-gray-600 group-hover:text-blue-600 mx-auto mb-2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <p class="text-sm font-medium text-gray-700 group-hover:text-blue-600">Buat Laporan</p>
                    </button>
                    <button
                        class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition group">
                        <svg class="w-8 h-8 text-gray-600 group-hover:text-blue-600 mx-auto mb-2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <p class="text-sm font-medium text-gray-700 group-hover:text-blue-600">Export Data</p>
                    </button>
                    <button
                        class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition group">
                        <svg class="w-8 h-8 text-gray-600 group-hover:text-blue-600 mx-auto mb-2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                        <p class="text-sm font-medium text-gray-700 group-hover:text-blue-600">Visualisasi</p>
                    </button>
                </div>
            </div> --}}
        </div>
    </div>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // Map data from Laravel
        const mapDataFromDB = @json($mapData);

        // Complete coordinates for Kabupaten/Kota and their Kecamatan in Sulawesi Tengah
        const coordinates = {
            // KOTA PALU
            'KOTA PALU': [-0.8917, 119.8707],
            'PALU BARAT': [-0.9045, 119.8324],
            'PALU SELATAN': [-0.9234, 119.8556],
            'PALU TIMUR': [-0.8756, 119.8889],
            'PALU UTARA': [-0.8512, 119.8445],
            'TATANGA': [-0.8234, 119.9123],
            'ULUJADI': [-0.9156, 119.8234],
            'MANTIKULORE': [-0.8823, 119.8123],
            'TAWAELI': [-0.8445, 119.7834],

            // KABUPATEN DONGGALA
            'KABUPATEN DONGGALA': [-0.6786682, 119.7525634],
            'PINEMBANI': [-1.0708582, 119.701869],
            'BANAWA': [-0.6754655, 119.7492593],
            'BANAWA SELATAN': [-0.8729103, 119.5872374],
            'BANAWA TENGAH': [-0.7188316, 119.7033956],
            'DAMPELAS': [0.2146097, 119.8665969],
            'LABUAN': [-0.6035866, 119.9046594],
            'SINDUE': [-0.6044678, 119.7985167],
            'SINDUE TOBATA': [-0.3377887, 119.7648141],
            'SINDUE TOMBUSABORA': [-0.49412, 119.768928],
            'SIRENJA': [-0.2105937, 119.8111196],
            'SOJOL': [0.4225292, 120.0202964],
            'SOJOL UTARA': [0.7408843, 120.1023154],
            'TANANTOVEA': [-0.6922214, 119.8470567],
            'BALAESANG': [-0.0497952, 119.8804039],
            'BALAESANG TANJUNG': [-0.1228887, 119.6867206],
            'RIO PAKAVA': [-1.2953627, 119.5522118],

            // KABUPATEN SIGI
            'KABUPATEN SIGI': [-1.3267, 119.9794],
            'BIROMARU': [-0.9823, 119.9456],
            'DOLO': [-1.0234, 120.1234],
            'DOLO BARAT': [-1.0456, 120.0823],
            'DOLO SELATAN': [-1.0678, 120.1567],
            'GUMBASA': [-1.2345, 120.0234],
            'KINOVARO': [-1.4567, 120.1823],
            'KULAWI': [-1.2789, 119.9123],
            'KULAWI SELATAN': [-1.3234, 119.8789],
            'LINDU': [-1.4123, 120.0456],
            'MARAWOLA': [-1.1234, 120.0567],
            'MARAWOLA BARAT': [-1.1456, 120.0123],
            'NOKILALAKI': [-1.5678, 120.2345],
            'PALOLO': [-1.2567, 120.1456],
            'PIPIKORO': [-1.3789, 119.7234],
            'SIGI BIROMARU': [-0.9456, 119.9823],
            'TANAMBULAVA': [-1.1823, 120.1789],

            // KABUPATEN POSO
            'KABUPATEN POSO': [-1.3959, 120.7537],
            'POSO KOTA': [-1.3967, 120.7523],
            'POSO KOTA SELATAN': [-1.4234, 120.7456],
            'POSO KOTA UTARA': [-1.3678, 120.7589],
            'POSO PESISIR': [-1.3234, 120.8234],
            'POSO PESISIR SELATAN': [-1.3567, 120.8567],
            'POSO PESISIR UTARA': [-1.2945, 120.8123],
            'LAGE': [-1.5234, 120.6789],
            'LORE BARAT': [-1.6789, 120.4567],
            'LORE SELATAN': [-1.7345, 120.5234],
            'LORE TENGAH': [-1.6234, 120.5678],
            'LORE TIMUR': [-1.5678, 120.6123],
            'LORE UTARA': [-1.5123, 120.5456],
            'PAMONA BARAT': [-1.4456, 120.8234],
            'PAMONA PUSELEMBA': [-1.4823, 120.7823],
            'PAMONA SELATAN': [-1.5234, 120.7234],
            'PAMONA TENGGARA': [-1.5567, 120.7567],
            'PAMONA TIMUR': [-1.4234, 120.8567],
            'PAMONA UTARA': [-1.3823, 120.7945],

            // KABUPATEN MOROWALI
            'KABUPATEN MOROWALI': [-2.3795, 121.8847],
            'BAHODOPI': [-2.1234, 121.7456],
            'BUNGKU BARAT': [-2.4567, 121.6789],
            'BUNGKU PESISIR': [-2.3234, 121.7823],
            'BUNGKU SELATAN': [-2.5234, 121.7234],
            'BUNGKU TENGAH': [-2.4123, 121.7456],
            'BUNGKU TIMUR': [-2.3456, 121.8567],
            'BUNGKU UTARA': [-2.2789, 121.7678],
            'LEMBO': [-2.6234, 121.9234],
            'LEMBO RAYA': [-2.6789, 121.9567],
            'MAMOSALATO': [-2.5678, 122.0123],
            'MENUI KEPULAUAN': [-2.1823, 122.1234],
            'MORI ATAS': [-2.7234, 121.5678],
            'MORI UTARA': [-2.6456, 121.6234],
            'PETASIA': [-2.4789, 121.9456],
            'PETASIA BARAT': [-2.5123, 121.9123],
            'PETASIA TIMUR': [-2.4345, 121.9789],
            'SOYO JAYA': [-2.3789, 122.0456],
            'WITA PONDA': [-2.2456, 121.9234],

            // KABUPATEN MOROWALI UTARA
            'KABUPATEN MOROWALI UTARA': [-1.9500, 121.3500],
            'BUMI RAYA': [-2.0234, 121.2345],
            'WITAPONDA': [-2.0456, 121.3234],

            // KABUPATEN TOLITOLI
            'KABUPATEN TOLITOLI': [1.0636, 120.7911],
            'BAOLAN': [0.9234, 120.8456],
            'BASIDONDO': [0.8567, 120.7234],
            'BUNOBOGU': [1.2345, 120.6789],
            'DAKO PAMEAN': [1.1234, 120.9123],
            'DAMPAL SELATAN': [0.7823, 120.8234],
            'DAMPAL UTARA': [0.8234, 120.8567],
            'DONDO': [1.0123, 120.6234],
            'GALANG': [1.1567, 120.7456],
            'LAMPASIO': [1.3456, 120.8234],
            'OGODEIDE': [0.9789, 120.9456],
            'TOLITOLI UTARA': [1.1234, 120.7823],

            // KABUPATEN BANGGAI
            'KABUPATEN BANGGAI': [-1.5595, 123.1969],
            'BALANTAK': [-1.2345, 123.4567],
            'BALANTAK SELATAN': [-1.2789, 123.4234],
            'BALANTAK UTARA': [-1.1923, 123.4891],
            'BANGKURUNG': [-0.9234, 123.2345],
            'BATUI': [-0.8456, 123.1234],
            'BATUI SELATAN': [-0.8789, 123.0956],
            'BUA': [-1.6789, 123.3456],
            'BUALEMO': [-1.7234, 123.4123],
            'KINTOM': [-1.4567, 123.2789],
            'LAMALA': [-1.3234, 123.1456],
            'LIANG': [-1.5234, 123.0234],
            'LOBU': [-0.7823, 123.3234],
            'LUWUK': [-0.9513, 122.7874],
            'LUWUK BARAT': [-0.9823, 122.7456],
            'LUWUK SELATAN': [-1.0123, 122.7823],
            'LUWUK TIMUR': [-0.9234, 122.8234],
            'LUWUK UTARA': [-0.9123, 122.7623],
            'MANTOH': [-1.1234, 123.4567],
            'MASAMA': [-1.2456, 123.0123],
            'MOILONG': [-1.0234, 123.1567],
            'NAMBO': [-1.3567, 122.9234],
            'NUHON': [-1.4123, 123.1234],
            'PAGIMANA': [-0.6789, 122.9456],
            'SIMPANG RAYA': [-1.1567, 122.8789],
            'TOILI': [-0.5234, 123.0234],
            'TOILI BARAT': [-0.5567, 122.9823],

            // KABUPATEN BANGGAI KEPULAUAN
            'KABUPATEN BANGGAI KEPULAUAN': [-1.6350, 123.4850],
            'BANGGAI': [-1.5678, 123.5234],
            'BANGGAI SELATAN': [-1.6234, 123.4567],
            'BANGGAI TENGAH': [-1.5923, 123.4891],
            'BANGGAI UTARA': [-1.5123, 123.5567],
            'BOKAN KEPULAUAN': [-1.7234, 123.6789],
            'BULAGI': [-2.0234, 123.3456],
            'BULAGI SELATAN': [-2.0789, 123.3123],
            'BULAGI UTARA': [-1.9678, 123.3789],
            'LABOBO': [-1.8234, 123.5234],
            'PELING TENGAH': [-1.7567, 123.4567],
            'TINANGKUNG': [-1.9123, 123.4234],
            'TINANGKUNG SELATAN': [-1.9567, 123.3923],
            'TINANGKUNG UTARA': [-1.8678, 123.4567],
            'TOTIKUM': [-1.4123, 123.7234],
            'TOTIKUM SELATAN': [-1.4567, 123.6891],

            // KABUPATEN BANGGAI LAUT
            'KABUPATEN BANGGAI LAUT': [-1.7000, 123.6500],
            'BANGGAI LAUT': [-1.6823, 123.6234],
            'BANGGAI LAUT TIMUR': [-1.6456, 123.6789],
            'BANGGAI LAUT UTARA': [-1.6234, 123.6456],
            'MADIDIHANG': [-1.8123, 123.6456],

            // KABUPATEN PARIGI MOUTONG
            'KABUPATEN PARIGI MOUTONG': [-0.6458, 120.7364],
            'AMPIBABO': [-0.8234, 120.5678],
            'BALINGGI': [-0.3456, 120.8234],
            'BOLANO': [-0.4567, 120.9123],
            'BOLANO LAMBUNU': [-0.4123, 120.9567],
            'KASIMBAR': [-0.7234, 120.6234],
            'MEPANGA': [-0.5234, 120.8567],
            'MOUTONG': [-0.5678, 120.7823],
            'ONGKA MALINO': [-0.2345, 120.9456],
            'PARIGI': [-0.6234, 120.7456],
            'PARIGI BARAT': [-0.6567, 120.7123],
            'PARIGI SELATAN': [-0.6789, 120.7234],
            'PARIGI TENGAH': [-0.6345, 120.7567],
            'PARIGI UTARA': [-0.5923, 120.7345],
            'PALASA': [-0.7567, 120.8234],
            'SAGIA': [-0.4789, 120.6789],
            'SIDOAN': [-0.3789, 120.7234],
            'SAUSU': [-0.5123, 120.6456],
            'TINOMBO': [-0.2123, 120.5678],
            'TINOMBO SELATAN': [-0.2456, 120.5345],
            'TORIBULU': [-0.6923, 120.8567],
            'TORUE': [-0.8567, 120.6789],
            'TAOPA': [-0.9234, 120.7123],

            // KABUPATEN TOJO UNA-UNA
            'KABUPATEN TOJO UNA-UNA': [-1.2800, 121.5400],
            'AMPANA KOTA': [-0.8634, 121.6423],
            'AMPANA TETE': [-0.8923, 121.6156],
            'TOJO': [-1.0234, 121.4567],
            'TOJO BARAT': [-1.0567, 121.4234],
            'UNA UNA': [-1.4234, 121.7234],
            'ULUBONGKA': [-1.2567, 121.3456],
            'TOGEAN': [-0.3456, 121.8234],
            'WALEA KEPULAUAN': [-1.5678, 122.1234],
            'WALEA BESAR': [-1.5234, 122.0789],
            'RATOLINDO': [-1.1234, 121.2345],
            'BATUDAKA': [-0.5234, 121.9456],

            // KABUPATEN BUOL
            'KABUPATEN BUOL': [0.8850, 121.4050],
            'BIAU': [1.0234, 121.2345],
            'BUKAL': [0.7234, 121.5678],
            'BUNOBOGU': [0.9567, 121.3234],
            'GADUNG': [0.8123, 121.4567],
            'KARAMAT': [0.9234, 121.5234],
            'LAKEA': [1.1234, 121.3567],
            'MOMUNU': [0.7823, 121.2789],
            'PALELEH': [0.8567, 121.3456],
            'PALELEH BARAT': [0.8234, 121.3123],
            'TILOAN': [1.0123, 121.4789]
        };

        // Store all markers and labels
        let allMarkers = [];
        let allLabels = [];
        let markerLayers = L.layerGroup();
        let labelLayers = L.layerGroup();

        // Helper function to get coordinates
        function getCoordinates(kecamatanName, kabupatenName) {
            // Try kecamatan name first
            if (kecamatanName) {
                const upperKecamatan = kecamatanName.toUpperCase();
                if (coordinates[upperKecamatan]) {
                    return coordinates[upperKecamatan];
                }
            }

            // Fallback to kabupaten
            const upperKabupaten = kabupatenName.toUpperCase();
            if (coordinates[upperKabupaten]) {
                return coordinates[upperKabupaten];
            }

            return null;
        }

        // Initialize the map centered on Sulawesi Tengah
        const map = L.map('map').setView([-1.4300, 121.4456], 8);

        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
        }).addTo(map);

        // Add marker and label layers to map
        markerLayers.addTo(map);
        labelLayers.addTo(map);

        // Custom icon for Kabupaten markers (BLUE)
        const kabupatenIcon = L.divIcon({
            className: 'custom-marker',
            html: `<div style="background-color: #2563eb; width: 32px; height: 32px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 3px 10px rgba(0,0,0,0.4);"></div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        // Custom icon for Kecamatan markers (GREEN)
        const kecamatanIcon = L.divIcon({
            className: 'custom-marker',
            html: `<div style="background-color: #16a34a; width: 26px; height: 26px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>`,
            iconSize: [26, 26],
            iconAnchor: [13, 26],
            popupAnchor: [0, -26]
        });

        // Format numbers
        const formatNumber = (num) => {
            return new Intl.NumberFormat('id-ID').format(num);
        };

        // Get unique kabupaten list for filter
        const uniqueKabupaten = [...new Set(mapDataFromDB.map(item => item.kabupaten))].sort();

        // Create filter control
        const filterControl = L.control({
            position: 'topright'
        });

        filterControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'filter-control');

            let kabupatenOptions = '<option value="">Semua Kabupaten/Kota</option>';
            uniqueKabupaten.forEach(kab => {
                kabupatenOptions += `<option value="${kab}">${kab}</option>`;
            });

            div.innerHTML = `
                <div class="filter-header">
                    <h4 class="filter-title">Filter & Pencarian</h4>
                    <button id="toggleFilter" class="toggle-button">−</button>
                </div>
                <div id="filterContent" class="filter-content">
                    <div class="filter-section">
                        <label class="filter-checkbox">
                            <input type="checkbox" id="showKabupaten" checked>
                            <span>Tampilkan Kabupaten/Kota</span>
                        </label>
                        <label class="filter-checkbox">
                            <input type="checkbox" id="showKecamatan" checked>
                            <span>Tampilkan Kecamatan</span>
                        </label>
                    </div>
                    <div class="filter-section">
                        <label class="filter-label">Filter Kabupaten/Kota:</label>
                        <select id="kabupatenFilter" class="filter-select">
                            ${kabupatenOptions}
                        </select>
                    </div>
                    <div class="filter-section">
                        <label class="filter-label">Pencarian Lokasi:</label>
                        <input type="text" id="searchLocation" class="filter-input" placeholder="Cari nama lokasi...">
                        <div id="searchResults" class="search-results"></div>
                    </div>
                    <button id="resetFilter" class="reset-button">Reset Semua</button>
                </div>
            `;

            // Prevent map interactions when clicking on control
            L.DomEvent.disableClickPropagation(div);
            L.DomEvent.disableScrollPropagation(div);

            return div;
        };

        filterControl.addTo(map);

        // Process map data and create markers
        mapDataFromDB.forEach(location => {
            const kabupatenName = location.kabupaten;
            const kecamatanName = location.kecamatan;
            const isKecamatan = kecamatanName && kecamatanName.trim() !== '' && kecamatanName !== 'null';

            const coords = getCoordinates(isKecamatan ? kecamatanName : null, kabupatenName);

            if (!coords) {
                console.warn(`Koordinat tidak ditemukan untuk: ${isKecamatan ? kecamatanName : kabupatenName}`);
                return;
            }

            const markerIcon = isKecamatan ? kecamatanIcon : kabupatenIcon;
            const markerColor = isKecamatan ? '#16a34a' : '#2563eb';
            const markerColorHover = isKecamatan ? '#15803d' : '#1d4ed8';
            const levelText = isKecamatan ? 'Kecamatan' : 'Kabupaten/Kota';

            // Create marker
            const marker = L.marker(coords, {
                icon: markerIcon
            });

            // Add permanent label
            const labelText = isKecamatan ? kecamatanName : kabupatenName;
            const labelIcon = L.divIcon({
                className: 'location-label',
                html: `<div class="label-content ${isKecamatan ? 'label-kecamatan' : 'label-kabupaten'}">${labelText}</div>`,
                iconSize: [null, null],
                iconAnchor: [0, isKecamatan ? 35 : 42]
            });

            const labelMarker = L.marker(coords, {
                icon: labelIcon,
                interactive: false
            });

            // Calculate percentages
            const persentasePBI = location.total_penduduk > 0 ?
                ((location.penerima_pbi / location.total_penduduk) * 100).toFixed(1) : 0;
            const persentasePKH = location.total_penduduk > 0 ?
                ((location.penerima_pkh / location.total_penduduk) * 100).toFixed(1) : 0;
            const persentaseSembako = location.total_penduduk > 0 ?
                ((location.penerima_sembako / location.total_penduduk) * 100).toFixed(1) : 0;

            // Create popup content
            const popupContent = `
                <div class="popup-container">
                    <div class="popup-header" style="background-color: ${markerColor};">
                        <h3 class="popup-title">
                            ${isKecamatan ? kecamatanName : kabupatenName}
                        </h3>
                        <p class="popup-code">
                            Kode: ${isKecamatan ? location.kode_wilayah : location.kode_kabupaten} | Level: ${levelText}
                        </p>
                        ${isKecamatan ? `<p class="popup-location">📍 ${kabupatenName}</p>` : ''}
                    </div>
                    
                    <div class="popup-section popup-demografi">
                        <div class="popup-row">
                            <span class="popup-label">Total Penduduk:</span>
                            <strong class="popup-value">${formatNumber(location.total_penduduk)}</strong>
                        </div>
                        <div class="popup-row">
                            <span class="popup-label">Total Keluarga:</span>
                            <strong class="popup-value">${formatNumber(location.total_keluarga)}</strong>
                        </div>
                    </div>

                    <div class="popup-section popup-bansos">
                        <p class="popup-section-title">PROGRAM BANTUAN SOSIAL</p>
                        <div class="popup-row">
                            <span class="popup-label">Penerima PBI JK:</span>
                            <div class="popup-value-group">
                                <strong class="popup-value">${formatNumber(location.penerima_pbi)}</strong>
                                <span class="popup-percentage">(${persentasePBI}%)</span>
                            </div>
                        </div>
                        <div class="popup-row">
                            <span class="popup-label">Penerima PKH:</span>
                            <div class="popup-value-group">
                                <strong class="popup-value">${formatNumber(location.penerima_pkh)}</strong>
                                <span class="popup-percentage">(${persentasePKH}%)</span>
                            </div>
                        </div>
                        <div class="popup-row">
                            <span class="popup-label">Penerima Sembako:</span>
                            <div class="popup-value-group">
                                <strong class="popup-value">${formatNumber(location.penerima_sembako)}</strong>
                                <span class="popup-percentage">(${persentaseSembako}%)</span>
                            </div>
                        </div>
                    </div>

                    <div class="popup-section popup-disabilitas">
                        <div class="popup-row">
                            <span class="popup-label">Penyandang Disabilitas:</span>
                            <strong class="popup-value">${formatNumber(location.total_disabilitas)}</strong>
                        </div>
                    </div>

                    <button 
                        onclick="window.location.href='{{ url('/dashboard/kabupaten') }}/${encodeURIComponent(kabupatenName)}'" 
                        class="popup-button"
                        style="background-color: ${markerColor};"
                        onmouseover="this.style.backgroundColor='${markerColorHover}'" 
                        onmouseout="this.style.backgroundColor='${markerColor}'">
                        Lihat Detail Lengkap
                    </button>
                </div>
            `;

            marker.bindPopup(popupContent, {
                maxWidth: 320,
                className: 'custom-popup',
                closeButton: true
            });

            marker.on('mouseover', function() {
                this.openPopup();
            });

            marker.on('click', function() {
                const zoomLevel = isKecamatan ? 12 : 10;
                map.flyTo(coords, zoomLevel, {
                    duration: 1.5,
                    easeLinearity: 0.25
                });
            });

            // Store marker data
            allMarkers.push({
                marker: marker,
                label: labelMarker,
                isKecamatan: isKecamatan,
                kabupaten: kabupatenName,
                name: isKecamatan ? kecamatanName : kabupatenName,
                coords: coords
            });

            // Add to layers
            markerLayers.addLayer(marker);
            labelLayers.addLayer(labelMarker);
        });

        // Filter function
        function applyFilters() {
            const showKabupaten = document.getElementById('showKabupaten').checked;
            const showKecamatan = document.getElementById('showKecamatan').checked;
            const selectedKabupaten = document.getElementById('kabupatenFilter').value;
            const searchTerm = document.getElementById('searchLocation').value.toLowerCase();

            markerLayers.clearLayers();
            labelLayers.clearLayers();

            allMarkers.forEach(item => {
                let show = true;

                // Check level filter
                if (item.isKecamatan && !showKecamatan) show = false;
                if (!item.isKecamatan && !showKabupaten) show = false;

                // Check kabupaten filter
                if (selectedKabupaten && item.kabupaten !== selectedKabupaten) show = false;

                // Check search filter
                if (searchTerm && !item.name.toLowerCase().includes(searchTerm)) show = false;

                if (show) {
                    markerLayers.addLayer(item.marker);
                    labelLayers.addLayer(item.label);
                }
            });
        }

        // Search with results dropdown
        function performSearch() {
            const searchTerm = document.getElementById('searchLocation').value.toLowerCase();
            const resultsDiv = document.getElementById('searchResults');

            if (searchTerm.length < 2) {
                resultsDiv.innerHTML = '';
                resultsDiv.style.display = 'none';
                applyFilters();
                return;
            }

            const matches = allMarkers.filter(item =>
                item.name.toLowerCase().includes(searchTerm)
            ).slice(0, 10); // Limit to 10 results

            if (matches.length > 0) {
                resultsDiv.innerHTML = matches.map(item => `
                    <div class="search-result-item" data-coords="${item.coords[0]},${item.coords[1]}" data-name="${item.name}">
                        <div class="result-name">${item.name}</div>
                        <div class="result-type">${item.isKecamatan ? 'Kecamatan' : 'Kabupaten/Kota'} - ${item.kabupaten}</div>
                    </div>
                `).join('');
                resultsDiv.style.display = 'block';

                // Add click handlers to search results
                document.querySelectorAll('.search-result-item').forEach(resultItem => {
                    resultItem.addEventListener('click', function() {
                        const coords = this.dataset.coords.split(',').map(Number);
                        const name = this.dataset.name;

                        // Find the marker and open its popup
                        const markerData = allMarkers.find(m => m.name === name);
                        if (markerData) {
                            map.flyTo(coords, markerData.isKecamatan ? 12 : 10, {
                                duration: 1.5,
                                easeLinearity: 0.25
                            });
                            markerData.marker.openPopup();
                        }

                        resultsDiv.style.display = 'none';
                        document.getElementById('searchLocation').value = name;
                    });
                });
            } else {
                resultsDiv.innerHTML = '<div class="no-results">Tidak ada hasil ditemukan</div>';
                resultsDiv.style.display = 'block';
            }

            applyFilters();
        }

        // Event listeners
        document.getElementById('showKabupaten').addEventListener('change', applyFilters);
        document.getElementById('showKecamatan').addEventListener('change', applyFilters);
        document.getElementById('kabupatenFilter').addEventListener('change', function() {
            applyFilters();
            // Clear search when kabupaten filter changes
            document.getElementById('searchLocation').value = '';
            document.getElementById('searchResults').style.display = 'none';
        });

        document.getElementById('searchLocation').addEventListener('input', performSearch);

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            const searchInput = document.getElementById('searchLocation');
            const resultsDiv = document.getElementById('searchResults');
            if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                resultsDiv.style.display = 'none';
            }
        });

        // Reset filter button
        document.getElementById('resetFilter').addEventListener('click', function() {
            document.getElementById('showKabupaten').checked = true;
            document.getElementById('showKecamatan').checked = true;
            document.getElementById('kabupatenFilter').value = '';
            document.getElementById('searchLocation').value = '';
            document.getElementById('searchResults').style.display = 'none';
            map.setView([-1.4300, 121.4456], 8);
            applyFilters();
        });

        // Toggle filter panel
        document.getElementById('toggleFilter').addEventListener('click', function() {
            const content = document.getElementById('filterContent');
            const button = this;

            if (content.style.display === 'none') {
                content.style.display = 'block';
                button.textContent = '−';
            } else {
                content.style.display = 'none';
                button.textContent = '+';
            }
        });

        // Add legend
        const legend = L.control({
            position: 'bottomright'
        });
        legend.onAdd = function() {
            const div = L.DomUtil.create('div', 'map-legend');
            div.innerHTML = `
            <div class="legend-content">
                <h4 class="legend-title">Legenda Peta</h4>
                <div class="legend-item">
                    <div class="legend-marker legend-kabupaten"></div>
                    <span class="legend-text">Kabupaten/Kota</span>
                </div>
                <div class="legend-item">
                    <div class="legend-marker legend-kecamatan"></div>
                    <span class="legend-text">Kecamatan</span>
                </div>
            </div>
        `;
            return div;
        };
        legend.addTo(map);

        // Add custom CSS for improved popup styling and labels
        const style = document.createElement('style');
        style.textContent = `
        /* Filter Control Styles */
        .filter-control {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            min-width: 280px;
            max-width: 320px;
            font-family: 'Figtree', sans-serif;
            overflow: hidden;
        }

        .filter-header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .toggle-button {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            transition: background 0.2s;
        }

        .toggle-button:hover {
            background: rgba(255,255,255,0.3);
        }

        .filter-content {
            padding: 16px;
            max-height: 500px;
            overflow-y: auto;
        }

        .filter-section {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .filter-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .filter-checkbox {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
            user-select: none;
        }

        .filter-checkbox:last-child {
            margin-bottom: 0;
        }

        .filter-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #2563eb;
        }

        .filter-checkbox span {
            font-size: 13px;
            color: #374151;
        }

        .filter-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .filter-select,
        .filter-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            font-family: 'Figtree', sans-serif;
            color: #374151;
            transition: border-color 0.2s;
        }

        .filter-select:focus,
        .filter-input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .filter-select {
            cursor: pointer;
            background: white;
        }

        .search-results {
            display: none;
            margin-top: 8px;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            max-height: 200px;
            overflow-y: auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .search-result-item {
            padding: 10px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.2s;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-item:hover {
            background: #f9fafb;
        }

        .result-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 3px;
        }

        .result-type {
            font-size: 11px;
            color: #6b7280;
        }

        .no-results {
            padding: 12px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
        }

        .reset-button {
            width: 100%;
            padding: 10px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 16px;
        }

        .reset-button:hover {
            background: #dc2626;
        }

        /* Location Labels */
        .location-label {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .label-content {
            font-family: 'Figtree', sans-serif;
            font-weight: 600;
            text-align: center;
            white-space: nowrap;
            padding: 4px 10px;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            pointer-events: none;
            font-size: 11px;
            line-height: 1.3;
        }

        .label-kabupaten {
            background-color: #2563eb;
            color: white;
            font-size: 12px;
            padding: 5px 12px;
            font-weight: 700;
            border: 2px solid white;
        }

        .label-kecamatan {
            background-color: #16a34a;
            color: white;
            font-size: 10px;
            padding: 3px 8px;
            border: 1.5px solid white;
        }

        /* Popup Container */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 0 !important;
            overflow: hidden;
        }
        
        .leaflet-popup-content {
            margin: 0 !important;
            font-family: 'Figtree', sans-serif;
            width: 300px !important;
        }
        
        .leaflet-popup-tip {
            box-shadow: 0 3px 14px rgba(0,0,0,0.1);
        }

        .popup-container {
            width: 100%;
        }

        /* Popup Header */
        .popup-header {
            color: white;
            padding: 16px;
            text-align: left;
        }

        .popup-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 6px 0;
            line-height: 1.3;
        }

        .popup-code {
            font-size: 11px;
            margin: 0;
            opacity: 0.95;
            line-height: 1.4;
        }

        .popup-location {
            font-size: 10px;
            margin: 4px 0 0 0;
            opacity: 0.85;
        }

        /* Popup Sections */
        .popup-section {
            padding: 14px 16px;
        }

        .popup-demografi {
            background-color: #f3f4f6;
        }

        .popup-bansos {
            background-color: #eff6ff;
        }

        .popup-disabilitas {
            background-color: #fef3c7;
        }

        .popup-section-title {
            font-size: 11px;
            font-weight: 600;
            color: #1e40af;
            margin: 0 0 10px 0;
            letter-spacing: 0.3px;
        }

        /* Popup Rows */
        .popup-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .popup-row:last-child {
            margin-bottom: 0;
        }

        .popup-label {
            font-size: 12px;
            color: #6b7280;
            flex-shrink: 0;
        }

        .popup-value {
            font-size: 14px;
            color: #111827;
            font-weight: 600;
        }

        .popup-disabilitas .popup-value {
            color: #92400e;
        }

        .popup-value-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .popup-percentage {
            font-size: 11px;
            color: #10b981;
            font-weight: 500;
        }

        /* Popup Button */
        .popup-button {
            width: calc(100% - 32px);
            margin: 12px 16px 16px 16px;
            padding: 12px;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .popup-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .popup-button:active {
            transform: translateY(0);
        }

        /* Custom Marker */
        .custom-marker {
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
            transition: transform 0.2s;
            cursor: pointer;
        }

        .custom-marker:hover {
            transform: scale(1.15);
        }

        /* Legend Styles */
        .map-legend {
            pointer-events: auto;
        }

        .legend-content {
            background: white;
            padding: 14px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-family: 'Figtree', sans-serif;
        }

        .legend-title {
            margin: 0 0 10px 0;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .legend-item:last-child {
            margin-bottom: 0;
        }

        .legend-marker {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
            flex-shrink: 0;
        }

        .legend-kabupaten {
            background-color: #2563eb;
        }

        .legend-kecamatan {
            background-color: #16a34a;
            width: 14px;
            height: 14px;
        }

        .legend-text {
            font-size: 12px;
            color: #6b7280;
        }

        /* Close Button Styling */
        .leaflet-popup-close-button {
            color: white !important;
            font-size: 24px !important;
            padding: 8px 12px !important;
            font-weight: 300 !important;
        }

        .leaflet-popup-close-button:hover {
            color: rgba(255,255,255,0.8) !important;
        }

        /* Scrollbar styling for filter content */
        .filter-content::-webkit-scrollbar,
        .search-results::-webkit-scrollbar {
            width: 6px;
        }

        .filter-content::-webkit-scrollbar-track,
        .search-results::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 3px;
        }

        .filter-content::-webkit-scrollbar-thumb,
        .search-results::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }

        .filter-content::-webkit-scrollbar-thumb:hover,
        .search-results::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    `;
        document.head.appendChild(style);
    </script>
</x-app-layout>
