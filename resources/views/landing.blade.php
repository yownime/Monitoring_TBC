<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TBC Monitoring System - Dashboard Interaktif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            pointer-events: none;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .map-container {
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-gradient">TBC Monitor</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="/admin" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="fas fa-cog mr-2"></i>Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="floating-element">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">
                    Sistem Monitoring TBC
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-3xl mx-auto">
                    Dashboard interaktif real-time untuk pemantauan kasus Tuberkulosis dengan teknologi canggih dan visualisasi data yang menarik
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/dashboard" class="bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                        <i class="fas fa-play mr-2"></i>Lihat Dashboard
                    </a>
                    <a href="#features" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-purple-600 transition-all">
                        <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Real-time Stats Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Statistik Real-time</h2>
                <p class="text-xl text-gray-600">Data terkini kasus TBC yang diperbarui secara otomatis</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Total Cases -->
                <div class="stat-card text-white p-6 rounded-2xl card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm font-medium">Total Kasus</p>
                            <p class="text-3xl font-bold" id="total-cases">-</p>
                        </div>
                        <div class="text-4xl opacity-80">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-sm text-white/80">Data real-time</span>
                        <div class="ml-2 w-2 h-2 bg-green-400 rounded-full pulse-animation"></div>
                    </div>
                </div>

                <!-- Active Cases -->
                <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white p-6 rounded-2xl card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm font-medium">Kasus Aktif</p>
                            <p class="text-3xl font-bold" id="active-cases">-</p>
                        </div>
                        <div class="text-4xl opacity-80">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-sm text-white/80">Memerlukan perhatian</span>
                        <div class="ml-2 w-2 h-2 bg-yellow-400 rounded-full pulse-animation"></div>
                    </div>
                </div>

                <!-- Recovered Cases -->
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white p-6 rounded-2xl card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm font-medium">Sembuh</p>
                            <p class="text-3xl font-bold" id="recovered-cases">-</p>
                        </div>
                        <div class="text-4xl opacity-80">
                            <i class="fas fa-heart"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-sm text-white/80">Berhasil diobati</span>
                        <div class="ml-2 w-2 h-2 bg-green-400 rounded-full"></div>
                    </div>
                </div>

                <!-- Deceased Cases -->
                <div class="bg-gradient-to-r from-gray-600 to-gray-800 text-white p-6 rounded-2xl card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/80 text-sm font-medium">Meninggal</p>
                            <p class="text-3xl font-bold" id="deceased-cases">-</p>
                        </div>
                        <div class="text-4xl opacity-80">
                            <i class="fas fa-heart-broken"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-sm text-white/80">Kasus fatal</span>
                        <div class="ml-2 w-2 h-2 bg-red-400 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Charts Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Analisis Data Interaktif</h2>
                <p class="text-xl text-gray-600">Visualisasi data yang memudahkan pemahaman tren kasus TBC</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <!-- Monthly Trend Chart -->
                <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900">Tren Bulanan</h3>
                        <select id="trendYear" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Loading...</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>

                <!-- Status Distribution -->
                <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Distribusi Status</h3>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Peta Sebaran Kasus</h3>
                <div class="map-container">
                    <div id="map" class="w-full h-full"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600">Teknologi canggih untuk monitoring TBC yang efektif</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 card-hover">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Analisis Real-time</h3>
                    <p class="text-gray-600">Data diperbarui secara otomatis dengan visualisasi interaktif yang memudahkan analisis</p>
                </div>

                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-green-50 to-emerald-100 card-hover">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marked-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pemetaan Geografis</h3>
                    <p class="text-gray-600">Visualisasi sebaran kasus pada peta interaktif untuk identifikasi area rawan</p>
                </div>

                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-pink-100 card-hover">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-brain text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Prediksi Cerdas</h3>
                    <p class="text-gray-600">Algoritma AI untuk prediksi tren kasus dan perencanaan strategis</p>
                </div>

                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-orange-50 to-red-100 card-hover">
                    <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Responsif</h3>
                    <p class="text-gray-600">Akses optimal di semua perangkat dengan desain yang adaptif</p>
                </div>

                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-100 card-hover">
                    <div class="w-16 h-16 bg-teal-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Keamanan Data</h3>
                    <p class="text-gray-600">Proteksi data sensitif dengan enkripsi tingkat tinggi</p>
                </div>

                <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-100 card-hover">
                    <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-download text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Export Data</h3>
                    <p class="text-gray-600">Kemudahan export data dalam berbagai format untuk analisis lanjutan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-bg py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-white mb-6">Mulai Monitoring TBC Hari Ini</h2>
            <p class="text-xl text-white/90 mb-8">
                Bergabunglah dengan sistem monitoring TBC terdepan untuk kesehatan masyarakat yang lebih baik
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/dashboard" class="bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                    <i class="fas fa-rocket mr-2"></i>Mulai Sekarang
                </a>
                <a href="/admin" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-purple-600 transition-all">
                    <i class="fas fa-cog mr-2"></i>Panel Admin
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">TBC Monitor</h3>
                    <p class="text-gray-400">Sistem monitoring TBC terdepan dengan teknologi canggih untuk kesehatan masyarakat yang lebih baik.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Fitur</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Dashboard Real-time</li>
                        <li>Analisis Data</li>
                        <li>Pemetaan Geografis</li>
                        <li>Prediksi Cerdas</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i>info@tbcmonitor.com</li>
                        <li><i class="fas fa-phone mr-2"></i>+62 123 456 7890</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 TBC Monitor. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        let monthlyChart = null;
        let statusChart = null;
        let map = null;

        // Load stats data
        async function loadStats() {
            try {
                const response = await fetch('/api/stats');
                const stats = await response.json();
                
                document.getElementById('total-cases').textContent = stats.total || 0;
                document.getElementById('active-cases').textContent = stats.active || 0;
                document.getElementById('recovered-cases').textContent = stats.recovered || 0;
                document.getElementById('deceased-cases').textContent = stats.deceased || 0;
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        // Load available years
        async function loadAvailableYears() {
            try {
                const response = await fetch('/api/available-years');
                const years = await response.json();
                const yearSelect = document.getElementById('trendYear');
                
                yearSelect.innerHTML = '';
                years.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    yearSelect.appendChild(option);
                });
                
                if (years.length > 0) {
                    yearSelect.value = years[0];
                    loadMonthlyTrend();
                }
            } catch (error) {
                console.error('Error loading years:', error);
            }
        }

        // Load monthly trend
        async function loadMonthlyTrend() {
            try {
                const year = document.getElementById('trendYear').value;
                const response = await fetch(`/api/monthly-trend?year=${year}`);
                const data = await response.json();
                
                if (monthlyChart) {
                    monthlyChart.destroy();
                }
                
                const ctx = document.getElementById('monthlyTrendChart').getContext('2d');
                monthlyChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Kasus TBC',
                            data: data,
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#667eea',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error loading monthly trend:', error);
            }
        }

        // Load status distribution
        async function loadStatusChart() {
            try {
                const response = await fetch('/api/stats');
                const stats = await response.json();
                
                if (statusChart) {
                    statusChart.destroy();
                }
                
                const ctx = document.getElementById('statusChart').getContext('2d');
                statusChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Aktif', 'Sembuh', 'Meninggal'],
                        datasets: [{
                            data: [stats.active, stats.recovered, stats.deceased],
                            backgroundColor: ['#f59e0b', '#10b981', '#6b7280'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error loading status chart:', error);
            }
        }

        // Load map data
        async function loadMap() {
            try {
                const response = await fetch('/api/map-data');
                const data = await response.json();
                
                map = L.map('map').setView([5.1794, 97.1414], 10);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                data.forEach(caseData => {
                    const color = caseData.status === 'active' ? '#f59e0b' : 
                                 caseData.status === 'recovered' ? '#10b981' : '#6b7280';
                    
                    L.circleMarker([caseData.lat, caseData.lng], {
                        radius: 8,
                        fillColor: color,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map).bindPopup(`
                        <div class="p-2">
                            <h4 class="font-semibold">${caseData.patient_name}</h4>
                            <p class="text-sm text-gray-600">${caseData.name}</p>
                            <p class="text-sm">Status: <span class="font-medium">${caseData.status}</span></p>
                            <p class="text-xs text-gray-500">Diagnosis: ${caseData.diagnosis_date}</p>
                        </div>
                    `);
                });
            } catch (error) {
                console.error('Error loading map:', error);
            }
        }

        // Event listeners
        document.getElementById('trendYear').addEventListener('change', loadMonthlyTrend);

        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadAvailableYears();
            loadStatusChart();
            loadMap();
            
            // Refresh stats every 30 seconds
            setInterval(loadStats, 30000);
        });
    </script>
</body>
</html>
