<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TBC Monitoring Dashboard</title>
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
        
        .status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .status.active {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            color: white;
        }
        
        .status.recovered {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .status.deceased {
            background: linear-gradient(135deg, #6b7280 0%, #374151 100%);
            color: white;
        }
        
        .status.treatment {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-white">
                            <i class="fas fa-chart-line mr-2"></i>TBC Monitor
                        </h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- <a href="/" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-home mr-1"></i>Landing
                    </a> -->
                    <a href="/admin" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-cog mr-1"></i>  Manajemen Data
                    </a>
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-white hover:text-gray-200 transition-colors"><i class="fas fa-right-from-bracket mr-1"></i> Logout</button>
                    </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="floating-element">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    Dashboard Monitoring TBC
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-3xl mx-auto">
                    Pantau perkembangan kasus Tuberkulosis secara real-time dengan visualisasi data yang interaktif
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Trend Chart -->
            <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Tren Kasus Bulanan</h3>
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
        <div class="bg-white p-6 rounded-2xl shadow-lg card-hover mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Peta Sebaran Kasus</h3>
                <div class="flex gap-3 items-center">
                    <select id="clusteringMethod" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="kmeans">K-Means</option>
                        <option value="dbscan">DBSCAN</option>
                        <option value="ahc">AHC (Hierarchical)</option>
                    </select>
                    <button onclick="performClustering()" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                        <i class="fas fa-project-diagram mr-2"></i>Klasterisasi
                    </button>
                </div>
            </div>
            <div class="map-container">
                <div id="map" class="w-full h-full"></div>
            </div>
        </div>

        

        <!-- Clustering Section -->
        <div class="bg-white p-6 rounded-2xl shadow-lg card-hover mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-project-diagram mr-2"></i>Analisis Klaster
            </h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Klaster</h4>
                    <div class="chart-container">
                        <canvas id="clusterChart"></canvas>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Detail Klaster</h4>
                    <div id="cluster-details" class="space-y-3">
                        <div class="text-center text-gray-500 py-8">Memuat data klaster...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forecast Section -->
        <div class="bg-white p-6 rounded-2xl shadow-lg card-hover mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">
                    <i class="fas fa-crystal-ball mr-2"></i>Prediksi Kasus
                </h3>
                <div class="flex gap-2">
                    <select id="forecastModel" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="linear">Linear Regression</option>
                        <option value="xgboost">XGBoost</option>
                        <option value="lstm">LSTM</option>
                    </select>
                    <select id="forecastHorizon" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan</option>
                        <option value="24">24 Bulan</option>
                    </select>
                    <button onclick="loadForecast()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        <i class="fas fa-play mr-1"></i>Prediksi
                    </button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="forecastChart"></canvas>
            </div>
        </div>

        <!-- Recent Cases Table -->
        <!-- <div class="bg-white p-6 rounded-2xl shadow-lg card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Kasus Terbaru</h3>
                <a href="/admin/management" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-cog mr-2"></i>Kelola Data
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama Pasien</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Kecamatan</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal Diagnosis</th>
                        </tr>
                    </thead>
                    <tbody id="recent-cases-table">
                        <tr>
                            <td colspan="4" class="text-center text-gray-500 py-8">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->

    <script>
        let monthlyChart = null;
        let statusChart = null;
        // Plugin to draw values on doughnut slices
        const ValueLabelsPlugin = {
            id: 'valueLabels',
            afterDatasetsDraw(chart, args, pluginOptions) {
                if (chart.config.type !== 'doughnut' && chart.config.type !== 'pie') return;
                const { ctx, data } = chart;
                const dataset = data.datasets[0];
                const meta = chart.getDatasetMeta(0);
                ctx.save();
                meta.data.forEach((arc, index) => {
                    const value = dataset.data[index];
                    if (value == null || value === 0) return;
                    const pos = arc.tooltipPosition();
                    ctx.fillStyle = (pluginOptions && pluginOptions.color) || '#111827';
                    ctx.font = (pluginOptions && pluginOptions.font) || 'bold 12px Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(value, pos.x, pos.y);
                });
                ctx.restore();
            }
        };
        if (window.Chart && !Chart.registry.plugins.get('valueLabels')) {
            Chart.register(ValueLabelsPlugin);
        }
        let forecastChart = null;
        let clusterChart = null;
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
                            },
                            valueLabels: {
                                color: '#111827',
                                font: 'bold 12px Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto'
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error loading status chart:', error);
            }
        }

        // Load recent cases
        async function loadRecentCases() {
            try {
                const response = await fetch('/api/recent-cases?limit=10');
                const cases = await response.json();
                const tbody = document.getElementById('recent-cases-table');
                
                if (cases.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-500 py-8">Tidak ada data kasus</td></tr>';
                    return;
                }
                
                tbody.innerHTML = cases.map(caseData => `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium">${caseData.patient_name}</td>
                        <td class="py-3 px-4"><span class="status ${caseData.status}">${caseData.status}</span></td>
                        <td class="py-3 px-4">${caseData.subdistrict || '-'}</td>
                        <td class="py-3 px-4">${caseData.diagnosis_date || '-'}</td>
                    </tr>
                `).join('');
            } catch (error) {
                console.error('Error loading recent cases:', error);
                document.getElementById('recent-cases-table').innerHTML = 
                    '<tr><td colspan="4" class="text-center text-red-500 py-8">Error memuat data</td></tr>';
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

        // Load forecast data
        async function loadForecast() {
            try {
                const model = document.getElementById('forecastModel').value;
                const horizon = document.getElementById('forecastHorizon').value;
                
                const response = await fetch(`/api/forecast?model=${model}&horizon=${horizon}`);
                const data = await response.json();
                
                if (forecastChart) {
                    forecastChart.destroy();
                }
                
                const ctx = document.getElementById('forecastChart').getContext('2d');
                forecastChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: [...data.history.labels, ...data.forecast.labels],
                        datasets: [
                            {
                                label: 'Data Historis',
                                data: [...data.history.counts, ...new Array(data.forecast.counts.length).fill(null)],
                                borderColor: '#667eea',
                                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                                tension: 0.4,
                                fill: false
                            },
                            {
                                label: 'Prediksi',
                                data: [...new Array(data.history.counts.length).fill(null), ...data.forecast.counts],
                                borderColor: '#f59e0b',
                                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                borderDash: [5, 5],
                                tension: 0.4,
                                fill: false
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top'
                            },
                            title: {
                                display: true,
                                text: `Prediksi Kasus TBC (${model.toUpperCase()})`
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
                console.error('Error loading forecast:', error);
            }
        }

        // K-Means Clustering Algorithm
        function kMeansClustering(data, k = 3, maxIterations = 100) {
            if (data.length === 0) return [];
            
            // Initialize centroids randomly
            let centroids = [];
            for (let i = 0; i < k; i++) {
                const randomIndex = Math.floor(Math.random() * data.length);
                centroids.push({
                    lat: data[randomIndex].lat,
                    lng: data[randomIndex].lng
                });
            }
            
            let clusters = [];
            let iterations = 0;
            
            while (iterations < maxIterations) {
                // Assign each point to the nearest centroid
                clusters = data.map(point => {
                    let minDistance = Infinity;
                    let clusterIndex = 0;
                    
                    centroids.forEach((centroid, index) => {
                        const distance = Math.sqrt(
                            Math.pow(point.lat - centroid.lat, 2) + 
                            Math.pow(point.lng - centroid.lng, 2)
                        );
                        if (distance < minDistance) {
                            minDistance = distance;
                            clusterIndex = index;
                        }
                    });
                    
                    return {
                        ...point,
                        cluster: clusterIndex,
                        distance: minDistance
                    };
                });
                
                // Update centroids
                const newCentroids = [];
                for (let i = 0; i < k; i++) {
                    const clusterPoints = clusters.filter(p => p.cluster === i);
                    if (clusterPoints.length > 0) {
                        const avgLat = clusterPoints.reduce((sum, p) => sum + p.lat, 0) / clusterPoints.length;
                        const avgLng = clusterPoints.reduce((sum, p) => sum + p.lng, 0) / clusterPoints.length;
                        newCentroids.push({ lat: avgLat, lng: avgLng });
                    } else {
                        newCentroids.push(centroids[i]);
                    }
                }
                
                // Check for convergence
                let converged = true;
                for (let i = 0; i < k; i++) {
                    const distance = Math.sqrt(
                        Math.pow(centroids[i].lat - newCentroids[i].lat, 2) + 
                        Math.pow(centroids[i].lng - newCentroids[i].lng, 2)
                    );
                    if (distance > 0.001) {
                        converged = false;
                        break;
                    }
                }
                
                centroids = newCentroids;
                iterations++;
                
                if (converged) break;
            }
            
            return clusters;
        }

        // DBSCAN Clustering Algorithm
        function dbscanClustering(data, eps = 0.01, minPts = 3) {
            if (data.length === 0) return [];
            
            const visited = new Set();
            const clustered = new Set();
            let clusterId = 0;
            const clusters = [];
            
            // Calculate distance between two points
            function distance(p1, p2) {
                return Math.sqrt(
                    Math.pow(p1.lat - p2.lat, 2) + 
                    Math.pow(p1.lng - p2.lng, 2)
                );
            }
            
            // Get neighbors within eps distance
            function getNeighbors(point, data) {
                return data.filter(p => distance(point, p) <= eps);
            }
            
            // Expand cluster
            function expandCluster(point, neighbors, clusterId, eps, minPts) {
                const cluster = [point];
                clustered.add(point);
                
                for (let i = 0; i < neighbors.length; i++) {
                    const neighbor = neighbors[i];
                    
                    if (!visited.has(neighbor)) {
                        visited.add(neighbor);
                        const neighborNeighbors = getNeighbors(neighbor, data);
                        
                        if (neighborNeighbors.length >= minPts) {
                            neighbors.push(...neighborNeighbors);
                        }
                    }
                    
                    if (!clustered.has(neighbor)) {
                        cluster.push(neighbor);
                        clustered.add(neighbor);
                    }
                }
                
                return cluster;
            }
            
            // Process each point
            data.forEach(point => {
                if (visited.has(point)) return;
                
                visited.add(point);
                const neighbors = getNeighbors(point, data);
                
                if (neighbors.length < minPts) {
                    // Noise point
                    clusters.push({
                        ...point,
                        cluster: -1, // Noise
                        distance: 0
                    });
                } else {
                    // Core point - expand cluster
                    const cluster = expandCluster(point, neighbors, clusterId, eps, minPts);
                    cluster.forEach(p => {
                        clusters.push({
                            ...p,
                            cluster: clusterId,
                            distance: distance(p, point)
                        });
                    });
                    clusterId++;
                }
            });
            
            return clusters;
        }

        // Agglomerative Hierarchical Clustering (AHC)
        function ahcClustering(data, k = 3) {
            if (data.length === 0) return [];
            
            // Calculate distance between two points
            function distance(p1, p2) {
                return Math.sqrt(
                    Math.pow(p1.lat - p2.lat, 2) + 
                    Math.pow(p1.lng - p2.lng, 2)
                );
            }
            
            // Calculate distance between two clusters (single linkage)
            function clusterDistance(cluster1, cluster2) {
                let minDist = Infinity;
                for (let p1 of cluster1) {
                    for (let p2 of cluster2) {
                        const dist = distance(p1, p2);
                        if (dist < minDist) {
                            minDist = dist;
                        }
                    }
                }
                return minDist;
            }
            
            // Initialize: each point is its own cluster
            let clusters = data.map((point, index) => ({
                id: index,
                points: [point],
                centroid: { lat: point.lat, lng: point.lng }
            }));
            
            // Merge clusters until we have k clusters
            while (clusters.length > k) {
                let minDist = Infinity;
                let mergeIndex1 = 0;
                let mergeIndex2 = 1;
                
                // Find the two closest clusters
                for (let i = 0; i < clusters.length; i++) {
                    for (let j = i + 1; j < clusters.length; j++) {
                        const dist = clusterDistance(clusters[i].points, clusters[j].points);
                        if (dist < minDist) {
                            minDist = dist;
                            mergeIndex1 = i;
                            mergeIndex2 = j;
                        }
                    }
                }
                
                // Merge the two closest clusters
                const mergedCluster = {
                    id: clusters[mergeIndex1].id,
                    points: [...clusters[mergeIndex1].points, ...clusters[mergeIndex2].points],
                    centroid: {
                        lat: (clusters[mergeIndex1].centroid.lat + clusters[mergeIndex2].centroid.lat) / 2,
                        lng: (clusters[mergeIndex1].centroid.lng + clusters[mergeIndex2].centroid.lng) / 2
                    }
                };
                
                // Remove the two clusters and add the merged one
                clusters.splice(mergeIndex2, 1);
                clusters.splice(mergeIndex1, 1);
                clusters.push(mergedCluster);
            }
            
            // Assign cluster IDs to points
            const result = [];
            clusters.forEach((cluster, clusterIndex) => {
                cluster.points.forEach(point => {
                    result.push({
                        ...point,
                        cluster: clusterIndex,
                        distance: distance(point, cluster.centroid)
                    });
                });
            });
            
            return result;
        }

        // Load clustering data
        async function loadClustering() {
            try {
                // Get map data for clustering
                const response = await fetch('/api/map-data');
                const mapData = await response.json();
                
                if (mapData.length === 0) {
                    document.getElementById('cluster-details').innerHTML = 
                        '<div class="text-center text-gray-500 py-8">Tidak ada data untuk klasterisasi</div>';
                    return;
                }
                
                // Get selected method
                const method = document.getElementById('clusteringMethod').value;
                let clusteredData = [];
                let methodName = '';
                
                // Perform clustering based on selected method
                switch (method) {
                    case 'kmeans':
                        clusteredData = kMeansClustering(mapData, 3);
                        methodName = 'K-Means';
                        break;
                    case 'dbscan':
                        clusteredData = dbscanClustering(mapData, 0.01, 3);
                        methodName = 'DBSCAN';
                        break;
                    case 'ahc':
                        clusteredData = ahcClustering(mapData, 3);
                        methodName = 'AHC (Hierarchical)';
                        break;
                    default:
                        clusteredData = kMeansClustering(mapData, 3);
                        methodName = 'K-Means';
                }
                
                // Group data by cluster
                const clusterGroups = {};
                clusteredData.forEach(point => {
                    const clusterKey = point.cluster >= 0 ? point.cluster : 'noise';
                    if (!clusterGroups[clusterKey]) {
                        clusterGroups[clusterKey] = [];
                    }
                    clusterGroups[clusterKey].push(point);
                });
                
                // Prepare data for charts
                const clusterLabels = Object.keys(clusterGroups).map(key => 
                    key === 'noise' ? 'Noise' : `Klaster ${parseInt(key) + 1}`
                );
                const clusterCounts = Object.values(clusterGroups).map(group => group.length);
                
                // Cluster distribution chart
                if (clusterChart) {
                    clusterChart.destroy();
                }
                
                const ctx = document.getElementById('clusterChart').getContext('2d');
                clusterChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: clusterLabels,
                        datasets: [{
                            data: clusterCounts,
                            backgroundColor: [
                                '#667eea',
                                '#f59e0b',
                                '#10b981',
                                '#ef4444',
                                '#8b5cf6',
                                '#06b6d4',
                                '#6c757d' // Gray for noise
                            ],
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

                // Cluster details
                const clusterDetails = document.getElementById('cluster-details');
                clusterDetails.innerHTML = `
                    <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-800">Metode: ${methodName}</h4>
                        <p class="text-sm text-blue-600">Total ${clusteredData.length} data point</p>
                    </div>
                    ${Object.entries(clusterGroups).map(([clusterKey, points]) => {
                        const isNoise = clusterKey === 'noise';
                        const clusterNum = isNoise ? 'Noise' : `Klaster ${parseInt(clusterKey) + 1}`;
                        const statusCounts = {};
                        let totalDistance = 0;
                        
                        points.forEach(point => {
                            statusCounts[point.status] = (statusCounts[point.status] || 0) + 1;
                            totalDistance += point.distance || 0;
                        });
                        
                        const dominantStatus = Object.entries(statusCounts)
                            .sort(([,a], [,b]) => b - a)[0]?.[0] || 'N/A';
                        
                        const avgDistance = points.length > 0 ? totalDistance / points.length : 0;
                        const locations = [...new Set(points.map(p => p.name))].slice(0, 3);
                        
                        return `
                            <div class="bg-gray-50 p-4 rounded-lg mb-3">
                                <div class="flex items-center justify-between mb-2">
                                    <h5 class="font-semibold text-gray-800">${clusterNum}</h5>
                                    <span class="bg-${isNoise ? 'gray' : 'blue'}-100 text-${isNoise ? 'gray' : 'blue'}-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        ${points.length} kasus
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600">
                                    <p><strong>Lokasi:</strong> ${locations.join(', ')}${locations.length < points.length ? '...' : ''}</p>
                                    <p><strong>Status Dominan:</strong> ${dominantStatus}</p>
                                    ${!isNoise ? `<p><strong>Rata-rata Jarak:</strong> ${avgDistance.toFixed(2)} km</p>` : ''}
                                </div>
                            </div>
                        `;
                    }).join('')}
                `;
                
            } catch (error) {
                console.error('Error loading clustering:', error);
                document.getElementById('cluster-details').innerHTML = 
                    '<div class="text-center text-red-500 py-8">Error memuat data klaster</div>';
            }
        }

        // Perform clustering on map
        async function performClustering() {
            try {
                const button = document.querySelector('button[onclick="performClustering()"]');
                const originalText = button.innerHTML;
                const method = document.getElementById('clusteringMethod').value;
                
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
                button.disabled = true;
                
                // Get map data
                const response = await fetch('/api/map-data');
                const mapData = await response.json();
                
                // Clear existing markers
                if (map) {
                    map.eachLayer(layer => {
                        if (layer instanceof L.CircleMarker) {
                            map.removeLayer(layer);
                        }
                    });
                }
                
                // Perform clustering based on selected method
                let clusteredData = [];
                let methodName = '';
                
                switch (method) {
                    case 'kmeans':
                        clusteredData = kMeansClustering(mapData, 3);
                        methodName = 'K-Means';
                        break;
                    case 'dbscan':
                        clusteredData = dbscanClustering(mapData, 0.01, 3);
                        methodName = 'DBSCAN';
                        break;
                    case 'ahc':
                        clusteredData = ahcClustering(mapData, 3);
                        methodName = 'AHC (Hierarchical)';
                        break;
                    default:
                        clusteredData = kMeansClustering(mapData, 3);
                        methodName = 'K-Means';
                }
                
                // Add cluster visualization
                const clusterColors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#feca57', '#ff9ff3', '#54a0ff'];
                
                clusteredData.forEach((location, index) => {
                    let clusterColor = '#6c757d'; // Default gray for noise
                    let clusterLabel = 'Noise';
                    
                    if (location.cluster >= 0) {
                        clusterColor = clusterColors[location.cluster % clusterColors.length];
                        clusterLabel = `Cluster ${location.cluster + 1}`;
                    }
                    
                    const marker = L.circleMarker([location.lat, location.lng], {
                        radius: Math.max(8, 12),
                        fillColor: clusterColor,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                    
                    marker.bindPopup(`
                        <div class="p-2">
                            <h4 class="font-semibold">${location.patient_name || location.name || 'Lokasi'}</h4>
                            <p class="text-sm text-gray-600">${location.name || 'Tidak tersedia'}</p>
                            <p class="text-sm">Status: <span class="font-medium">${location.status}</span></p>
                            <p class="text-xs text-gray-500">${clusterLabel}</p>
                            <p class="text-xs text-gray-500">Method: ${methodName}</p>
                            ${location.distance ? `<p class="text-xs text-gray-500">Distance: ${location.distance.toFixed(2)} km</p>` : ''}
                        </div>
                    `);
                });
                
                // Add cluster centroids (only for K-means and AHC)
                if (method === 'kmeans' || method === 'ahc') {
                    const centroids = {};
                    clusteredData.forEach(point => {
                        if (point.cluster >= 0) {
                            if (!centroids[point.cluster]) {
                                centroids[point.cluster] = { lat: 0, lng: 0, count: 0 };
                            }
                            centroids[point.cluster].lat += point.lat;
                            centroids[point.cluster].lng += point.lng;
                            centroids[point.cluster].count++;
                        }
                    });
                    
                    Object.entries(centroids).forEach(([clusterIndex, centroid]) => {
                        const avgLat = centroid.lat / centroid.count;
                        const avgLng = centroid.lng / centroid.count;
                        const clusterColor = clusterColors[clusterIndex % clusterColors.length];
                        
                        L.circleMarker([avgLat, avgLng], {
                            radius: 15,
                            fillColor: clusterColor,
                            color: '#fff',
                            weight: 3,
                            opacity: 1,
                            fillOpacity: 0.9
                        }).addTo(map).bindPopup(`
                            <div class="p-2">
                                <h4 class="font-semibold">Centroid ${methodName}</h4>
                                <p class="text-sm">Cluster ${parseInt(clusterIndex) + 1}</p>
                                <p class="text-sm">${centroid.count} kasus</p>
                            </div>
                        `);
                    });
                }
                
                // Reload clustering analysis
                loadClustering();
                
                button.innerHTML = originalText;
                button.disabled = false;
                
            } catch (error) {
                console.error('Error performing clustering:', error);
                const button = document.querySelector('button[onclick="performClustering()"]');
                button.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>Error';
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-project-diagram mr-2"></i>Klasterisasi';
                    button.disabled = false;
                }, 2000);
            }
        }

        // Event listeners
        document.getElementById('trendYear').addEventListener('change', loadMonthlyTrend);

        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadAvailableYears();
            loadStatusChart();
            loadRecentCases();
            loadMap();
            loadClustering();
            
            // Load initial forecast
            loadForecast();
            
            // Refresh data every 30 seconds
            setInterval(() => {
                loadStats();
                loadRecentCases();
            }, 30000);
        });
    </script>
</body>
</html>
