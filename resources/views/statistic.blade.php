<x-app-layout>
    @section('content')
        <div class="container mx-auto px-4 py-8" x-data="statisticsData()">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Statistik Data Kependudukan</h1>
                <p class="text-gray-600">Visualisasi dan analisis data kependudukan</p>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Filter Data</h2>
                    <button @click="resetFilters()" class="text-sm text-blue-600 hover:text-blue-800">
                        Reset Filter
                    </button>
                </div>

                <form @submit.prevent="loadStatistics()" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Provinsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Provinsi</label>
                        <select x-model="filters.provinsi"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Provinsi</option>
                            @foreach ($filterOptions['provinsi'] as $prov)
                                <option value="{{ $prov }}">{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kabupaten -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten</label>
                        <select x-model="filters.kabupaten"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Kabupaten</option>
                            @foreach ($filterOptions['kabupaten'] as $kab)
                                <option value="{{ $kab }}">{{ $kab }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
                        <select x-model="filters.kecamatan"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Kecamatan</option>
                            @foreach ($filterOptions['kecamatan'] as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                        <select x-model="filters.jenis_kelamin"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <!-- Apply Button -->
                    <div class="md:col-span-2 lg:col-span-4">
                        <button type="submit"
                            class="w-full md:w-auto px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <span x-show="!loading">Terapkan Filter</span>
                            <span x-show="loading">Loading...</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Penduduk</p>
                            <p class="text-3xl font-bold text-gray-800"
                                x-text="formatNumber(stats.summary?.total_penduduk || 0)"></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Keluarga</p>
                            <p class="text-3xl font-bold text-gray-800"
                                x-text="formatNumber(stats.summary?.total_keluarga || 0)"></p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Laki-laki</p>
                            <p class="text-3xl font-bold text-gray-800"
                                x-text="formatNumber(stats.summary?.laki_laki || 0)"></p>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Perempuan</p>
                            <p class="text-3xl font-bold text-gray-800"
                                x-text="formatNumber(stats.summary?.perempuan || 0)"></p>
                        </div>
                        <div class="bg-pink-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Age Distribution Chart -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Usia</h3>
                    <canvas id="ageChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>

                <!-- Gender Distribution Chart -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Jenis Kelamin</h3>
                    <canvas id="genderChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>

                <!-- Marital Status Chart -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Perkawinan</h3>
                    <canvas id="maritalChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>

                <!-- Bansos Distribution Chart -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Bantuan Sosial</h3>
                    <canvas id="bansosChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <!-- Regional Distribution -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Kabupaten Distribution -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 Kabupaten</h3>
                    <canvas id="kabupatenChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>

                <!-- Kecamatan Distribution -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 10 Kecamatan</h3>
                    <canvas id="kecamatanChart" class="w-full" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <!-- Family Size Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Ukuran Keluarga</h3>
                <canvas id="familySizeChart" class="w-full" style="max-height: 300px;"></canvas>
            </div>
        </div>

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
            <script>
                function statisticsData() {
                    return {
                        filters: {
                            provinsi: '',
                            kabupaten: '',
                            kecamatan: '',
                            jenis_kelamin: ''
                        },
                        stats: @json($stats),
                        loading: false,
                        charts: {},

                        init() {
                            this.renderCharts();
                        },

                        formatNumber(num) {
                            return new Intl.NumberFormat('id-ID').format(num);
                        },

                        resetFilters() {
                            this.filters = {
                                provinsi: '',
                                kabupaten: '',
                                kecamatan: '',
                                jenis_kelamin: ''
                            };
                            this.loadStatistics();
                        },

                        async loadStatistics() {
                            this.loading = true;
                            try {
                                const params = new URLSearchParams();
                                Object.keys(this.filters).forEach(key => {
                                    if (this.filters[key]) {
                                        params.append(key, this.filters[key]);
                                    }
                                });

                                const response = await fetch(`{{ route('statistics.api') }}?${params}`);
                                this.stats = await response.json();
                                this.renderCharts();
                            } catch (error) {
                                console.error('Error loading statistics:', error);
                            } finally {
                                this.loading = false;
                            }
                        },

                        destroyCharts() {
                            Object.values(this.charts).forEach(chart => {
                                if (chart) chart.destroy();
                            });
                            this.charts = {};
                        },

                        renderCharts() {
                            this.destroyCharts();
                            this.$nextTick(() => {
                                this.renderAgeChart();
                                this.renderGenderChart();
                                this.renderMaritalChart();
                                this.renderBansosChart();
                                this.renderKabupatenChart();
                                this.renderKecamatanChart();
                                this.renderFamilySizeChart();
                            });
                        },

                        renderAgeChart() {
                            const ctx = document.getElementById('ageChart');
                            if (!ctx) return;

                            const labels = this.stats.age_groups?.map(item => item.age_group) || [];
                            const data = this.stats.age_groups?.map(item => item.total) || [];

                            this.charts.age = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Jumlah Penduduk',
                                        data: data,
                                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                        borderColor: 'rgba(59, 130, 246, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        },

                        renderGenderChart() {
                            const ctx = document.getElementById('genderChart');
                            if (!ctx) return;

                            const data = [
                                this.stats.summary?.laki_laki || 0,
                                this.stats.summary?.perempuan || 0
                            ];

                            this.charts.gender = new Chart(ctx, {
                                type: 'doughnut',
                                data: {
                                    labels: ['Laki-laki', 'Perempuan'],
                                    datasets: [{
                                        data: data,
                                        backgroundColor: [
                                            'rgba(99, 102, 241, 0.8)',
                                            'rgba(236, 72, 153, 0.8)'
                                        ],
                                        borderWidth: 2
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        }
                                    }
                                }
                            });
                        },

                        renderMaritalChart() {
                            const ctx = document.getElementById('maritalChart');
                            if (!ctx) return;

                            const labels = this.stats.marital_status?.map(item => item.status_perkawinan) || [];
                            const data = this.stats.marital_status?.map(item => item.total) || [];

                            this.charts.marital = new Chart(ctx, {
                                type: 'pie',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        data: data,
                                        backgroundColor: [
                                            'rgba(59, 130, 246, 0.8)',
                                            'rgba(16, 185, 129, 0.8)',
                                            'rgba(251, 191, 36, 0.8)',
                                            'rgba(239, 68, 68, 0.8)',
                                            'rgba(139, 92, 246, 0.8)'
                                        ],
                                        borderWidth: 2
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        }
                                    }
                                }
                            });
                        },

                        renderBansosChart() {
                            const ctx = document.getElementById('bansosChart');
                            if (!ctx) return;

                            this.charts.bansos = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['PBI/JK', 'PKH', 'Sembako', 'Tidak Ada'],
                                    datasets: [{
                                        label: 'Jumlah Penerima',
                                        data: [
                                            this.stats.bansos?.pbi || 0,
                                            this.stats.bansos?.pkh || 0,
                                            this.stats.bansos?.sembako || 0,
                                            this.stats.bansos?.none || 0
                                        ],
                                        backgroundColor: [
                                            'rgba(59, 130, 246, 0.8)',
                                            'rgba(16, 185, 129, 0.8)',
                                            'rgba(251, 191, 36, 0.8)',
                                            'rgba(156, 163, 175, 0.8)'
                                        ],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        },

                        renderKabupatenChart() {
                            const ctx = document.getElementById('kabupatenChart');
                            if (!ctx) return;

                            const labels = this.stats.kabupaten?.map(item => item.kabupaten) || [];
                            const data = this.stats.kabupaten?.map(item => item.total) || [];

                            this.charts.kabupaten = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Jumlah Penduduk',
                                        data: data,
                                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                        borderColor: 'rgba(16, 185, 129, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    indexAxis: 'y',
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        x: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        },

                        renderKecamatanChart() {
                            const ctx = document.getElementById('kecamatanChart');
                            if (!ctx) return;

                            const labels = this.stats.kecamatan?.map(item => item.kecamatan) || [];
                            const data = this.stats.kecamatan?.map(item => item.total) || [];

                            this.charts.kecamatan = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Jumlah Penduduk',
                                        data: data,
                                        backgroundColor: 'rgba(251, 191, 36, 0.8)',
                                        borderColor: 'rgba(251, 191, 36, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    indexAxis: 'y',
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        x: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        },

                        renderFamilySizeChart() {
                            const ctx = document.getElementById('familySizeChart');
                            if (!ctx) return;

                            const familySize = this.stats.family_size || {};
                            const labels = ['1-2 Anggota', '3-4 Anggota', '5-6 Anggota', '7+ Anggota'];
                            const data = [
                                familySize['1-2'] || 0,
                                familySize['3-4'] || 0,
                                familySize['5-6'] || 0,
                                familySize['7+'] || 0
                            ];

                            this.charts.familySize = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Jumlah Keluarga',
                                        data: data,
                                        backgroundColor: 'rgba(139, 92, 246, 0.8)',
                                        borderColor: 'rgba(139, 92, 246, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        }
                    }
                }
            </script>
        @endpush
    </x-app-layout>
