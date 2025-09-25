<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TBC Paru - Aceh Utara</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .map-container {
            height: 500px;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .sidebar-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }
        
        .clustering-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-top: 20px;
            border: 1px solid #e5e7eb;
        }
        
        .leaflet-control-zoom {
            border: none !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
        }
        
        .leaflet-control-zoom a {
            background-color: white !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
        }
        
        .leaflet-control-zoom a:hover {
            background-color: #f9fafb !important;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-card.active {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.recovered {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-card.deaths {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Dashboard TBC Paru - Aceh Utara</h1>
            <nav class="flex space-x-4">
                <a href="/dashboard" class="hover:text-blue-200 transition-colors">Dashboard</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container mx-auto p-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <!-- Map Section (Left) -->
            <div class="lg:col-span-3">
                <div class="map-container" id="map"></div>
                
                <!-- Clustering Controls (Bottom Left) -->
                <div class="clustering-card p-4 mt-4">
                    <h3 class="text-lg font-semibold mb-3 text-gray-800">Klasterisasi Kecamatan</h3>
                    <div class="flex items-center space-x-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Metode</label>
                            <select class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="kmeans">KMeans</option>
                                <option value="hierarchical">Hierarchical</option>
                                <option value="dbscan">DBSCAN</option>
                            </select>
                        </div>
                        <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md font-medium transition-colors">
                            Lakukan Klasterisasi
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar (Right) -->
            <div class="lg:col-span-1">
                <!-- Statistik Ringkas -->
                <div class="sidebar-card p-4">
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">Statistik Ringkas</h3>
                    <div class="space-y-3">
                        <div class="stat-card p-3 rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm opacity-90">Total Kasus</p>
                                    <p class="text-2xl font-bold" id="total-cases">11</p>
                                </div>
                                <div class="text-3xl opacity-80">📊</div>
                            </div>
                        </div>
                        <div class="stat-card active p-3 rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm opacity-90">Kasus Aktif</p>
                                    <p class="text-2xl font-bold" id="active-cases">4</p>
                                </div>
                                <div class="text-3xl opacity-80">⚠️</div>
                            </div>
                        </div>
                        <div class="stat-card recovered p-3 rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm opacity-90">Sembuh</p>
                                    <p class="text-2xl font-bold" id="recovered-cases">3</p>
                                </div>
                                <div class="text-3xl opacity-80">✅</div>
                            </div>
                        </div>
                        <div class="stat-card deaths p-3 rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm opacity-90">Meninggal</p>
                                    <p class="text-2xl font-bold" id="deceased-cases">1</p>
                                </div>
                                <div class="text-3xl opacity-80">💔</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tren Kasus Bulanan -->
                <div class="sidebar-card p-4">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-800">Tren Kasus Bulanan</h3>
                        <select id="trendYear" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                        </select>
                    </div>
                    <div class="h-48">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>

                <!-- Prediksi Akumulasi -->
                <div class="sidebar-card p-4">
                    <h3 class="text-lg font-semibold mb-3 text-gray-800">Prediksi Akumulasi</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                            <select class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="linear">Linear Regression (fast)</option>
                                <option value="polynomial">Polynomial Regression</option>
                                <option value="exponential">Exponential Smoothing</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">N bulan ke depan</label>
                            <div class="flex items-center space-x-2">
                                <input type="number" value="6" min="1" max="12" 
                                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button class="bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded">▲</button>
                                <button class="bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded">▼</button>
                            </div>
                        </div>
                        <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-md font-medium transition-colors">
                            Predict
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing components...');
            
            // Initialize Map
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                console.log('Initializing map...');
                const map = L.map('map').setView([5.1794, 97.1414], 10);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Add markers
                const markers = [
                    { lat: 5.1794, lng: 97.1414, name: 'Lhokseumawe', status: 'active', patient: 'Ahmad Rizki' },
                    { lat: 5.2, lng: 97.1, name: 'Banda Aceh', status: 'recovered', patient: 'Siti Aminah' },
                    { lat: 5.15, lng: 97.2, name: 'Langsa', status: 'treatment', patient: 'Budi Santoso' },
                    { lat: 5.1, lng: 97.0, name: 'Aceh Timur', status: 'active', patient: 'Maya Sari' },
                    { lat: 5.25, lng: 97.3, name: 'Aceh Tengah', status: 'recovered', patient: 'Rudi Hartono' }
                ];
                
                markers.forEach(marker => {
                    const color = marker.status === 'active' ? '#ef4444' : 
                                 marker.status === 'recovered' ? '#10b981' : '#f59e0b';
                    
                    L.circleMarker([marker.lat, marker.lng], {
                        radius: 12,
                        fillColor: color,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map).bindPopup(`
                        <div class="p-2">
                            <h3 class="font-bold">${marker.name}</h3>
                            <p class="text-sm">Pasien: ${marker.patient}</p>
                            <p class="text-sm">Status: ${marker.status}</p>
                        </div>
                    `);
                });
                
                console.log('Map initialized with markers');
            }
            
            // Initialize Chart
            const chartContainer = document.getElementById('monthlyTrendChart');
            if (chartContainer) {
                console.log('Initializing chart...');
                const ctx = chartContainer.getContext('2d');
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Kasus TBC',
                            data: [2, 1, 3, 2, 1, 1, 1, 0, 0, 0, 0, 0],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
                
                console.log('Chart initialized');
            }
        });
        // Load map data directly
        console.log('Loading map data directly...');
        const directMapData = [
            { lat: 5.1794, lng: 97.1414, name: 'Lhokseumawe', cases: 1, status: 'active', patient_name: 'Ahmad Rizki', diagnosis_date: '2024-01-15' },
            { lat: 5.2, lng: 97.1, name: 'Banda Aceh', cases: 1, status: 'recovered', patient_name: 'Siti Aminah', diagnosis_date: '2024-02-10' },
            { lat: 5.15, lng: 97.2, name: 'Langsa', cases: 1, status: 'treatment', patient_name: 'Budi Santoso', diagnosis_date: '2024-03-05' },
            { lat: 5.1, lng: 97.0, name: 'Aceh Timur', cases: 1, status: 'active', patient_name: 'Maya Sari', diagnosis_date: '2024-04-12' },
            { lat: 5.25, lng: 97.3, name: 'Aceh Tengah', cases: 1, status: 'recovered', patient_name: 'Rudi Hartono', diagnosis_date: '2024-05-20' }
        ];
        
        if (map) {
            directMapData.forEach((caseData, index) => {
                console.log(`Adding direct marker ${index + 1}:`, caseData);
                const marker = L.circleMarker([caseData.lat, caseData.lng], {
                    radius: 12,
                    fillColor: getStatusColor({[caseData.status]: 1}),
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map);
                
                marker.bindPopup(`
                    <div class="p-2">
                        <h3 class="font-bold">${caseData.name}</h3>
                        <p class="text-sm">Pasien: ${caseData.patient_name}</p>
                        <p class="text-sm">Status: ${getStatusLabel(caseData.status)}</p>
                        <p class="text-xs text-gray-500">Diagnosis: ${caseData.diagnosis_date}</p>
                    </div>
                `);
            });
        }
        console.log('Direct markers added to map');
        
        // Test map data API - Simple version
        setTimeout(() => {
            fetch('/api/map-data')
                .then(response => {
                    console.log('Map API response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Direct API test - Map data:', data);
                    if (data && data.length > 0) {
                        data.forEach((caseData, index) => {
                            console.log(`Adding marker ${index + 1}:`, caseData);
                            const marker = L.circleMarker([caseData.lat, caseData.lng], {
                                radius: 10,
                                fillColor: getStatusColor({[caseData.status]: 1}),
                                color: '#fff',
                                weight: 2,
                                opacity: 1,
                                fillOpacity: 0.8
                            }).addTo(map);
                            
                            marker.bindPopup(`
                                <div class="p-2">
                                    <h3 class="font-bold">${caseData.name}</h3>
                                    <p class="text-sm">Pasien: ${caseData.patient_name}</p>
                                    <p class="text-sm">Status: ${getStatusLabel(caseData.status)}</p>
                                    <p class="text-xs text-gray-500">Diagnosis: ${caseData.diagnosis_date}</p>
                                </div>
                            `);
                        });
                        console.log('All markers added to map');
                    } else {
                        console.log('No data received from API');
                    }
                })
                .catch(error => {
                    console.error('Direct map API test error:', error);
                    // Fallback data if API fails
                    console.log('Using fallback map data...');
                    const fallbackData = [
                        { lat: 5.1794, lng: 97.1414, name: 'Lhokseumawe', cases: 1, status: 'active', patient_name: 'Sample Patient', diagnosis_date: '2024-01-15' },
                        { lat: 5.2, lng: 97.1, name: 'Banda Aceh', cases: 1, status: 'recovered', patient_name: 'Sample Patient 2', diagnosis_date: '2024-02-10' },
                        { lat: 5.15, lng: 97.2, name: 'Langsa', cases: 1, status: 'treatment', patient_name: 'Sample Patient 3', diagnosis_date: '2024-03-05' },
                        { lat: 5.1, lng: 97.0, name: 'Aceh Timur', cases: 1, status: 'active', patient_name: 'Sample Patient 4', diagnosis_date: '2024-04-12' },
                        { lat: 5.25, lng: 97.3, name: 'Aceh Tengah', cases: 1, status: 'recovered', patient_name: 'Sample Patient 5', diagnosis_date: '2024-05-20' }
                    ];
                    
                    fallbackData.forEach((caseData, index) => {
                        console.log(`Adding fallback marker ${index + 1}:`, caseData);
                        const marker = L.circleMarker([caseData.lat, caseData.lng], {
                            radius: 10,
                            fillColor: getStatusColor({[caseData.status]: 1}),
                            color: '#fff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.8
                        }).addTo(map);
                        
                        marker.bindPopup(`
                            <div class="p-2">
                                <h3 class="font-bold">${caseData.name}</h3>
                                <p class="text-sm">Pasien: ${caseData.patient_name}</p>
                                <p class="text-sm">Status: ${getStatusLabel(caseData.status)}</p>
                                <p class="text-xs text-gray-500">Diagnosis: ${caseData.diagnosis_date}</p>
                            </div>
                        `);
                    });
                });
        }, 1000);
        
        loadMapData();
        
        // Monthly Trend Chart
        console.log('Initializing chart...');
        const chartContainer = document.getElementById('monthlyTrendChart');
        console.log('Chart container:', chartContainer);
        
        let monthlyChart;
        let ctx;
        if (chartContainer) {
            ctx = document.getElementById('monthlyTrendChart').getContext('2d');
            console.log('Chart context:', ctx);
        } else {
            console.error('Chart container not found!');
        }
        
        // Create chart directly
        console.log('Creating chart directly...');
        if (ctx) {
            monthlyChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Kasus TBC',
                    data: [2, 1, 3, 2, 1, 1, 1, 0, 0, 0, 0, 0],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4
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
                        beginAtZero: true
                    }
                }
            }
        });
        console.log('Direct chart created successfully');
        }
        
        async function loadMonthlyTrend() {
            try {
                const year = document.getElementById('trendYear').value;
                console.log('Loading monthly trend for year:', year);
                const response = await fetch(`/api/monthly-trend?year=${year}`);
                console.log('Monthly trend response status:', response.status);
                const monthlyData = await response.json();
                console.log('Monthly trend loaded:', monthlyData);
                
                // Destroy existing chart if it exists
                if (monthlyChart) {
                    monthlyChart.destroy();
                }
                
                monthlyChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Kasus TBC',
                            data: monthlyData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            } catch (error) {
                console.error('Error loading monthly trend:', error);
            }
        });
        
        // Load available years and populate selector
        async function loadAvailableYears() {
            try {
                const response = await fetch('/api/available-years');
                const years = await response.json();
                const yearSelect = document.getElementById('trendYear');
                
                // Clear existing options
                yearSelect.innerHTML = '';
                
                // Add years to selector
                years.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    yearSelect.appendChild(option);
                });
                
                // Set current year as default
                const currentYear = new Date().getFullYear();
                if (years.includes(currentYear)) {
                    yearSelect.value = currentYear;
                } else if (years.length > 0) {
                    yearSelect.value = years[0];
                }
            } catch (error) {
                console.error('Error loading available years:', error);
            }
        }

        // Add event listener for year selector
        document.getElementById('trendYear').addEventListener('change', function() {
            // Show loading state
            const chartContainer = document.getElementById('monthlyTrendChart');
            if (chartContainer) {
                chartContainer.style.opacity = '0.5';
            }
            
            loadMonthlyTrend().then(() => {
                // Restore opacity after loading
                if (chartContainer) {
                    chartContainer.style.opacity = '1';
                }
            });
        });

        // Load available years and monthly trend data
        setTimeout(async () => {
            await loadAvailableYears();
        loadMonthlyTrend();
        }, 1500);
        
        // Fallback chart if API fails
        setTimeout(() => {
            if (!monthlyChart) {
                monthlyChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Kasus TBC',
                            data: [2, 1, 3, 2, 1, 1, 1, 0, 0, 0, 0, 0],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0,0,0,0.8)',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                borderColor: '#3b82f6',
                                borderWidth: 1
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                },
                                ticks: {
                                    color: '#6b7280'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#6b7280'
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        }
                    }
                });
            }
        }, 2000);
        
        // Load statistics
        async function loadStats() {
            try {
                console.log('Loading stats...');
                const response = await fetch('/api/stats');
                console.log('Stats response status:', response.status);
                const stats = await response.json();
                console.log('Stats loaded:', stats);
                
                document.getElementById('total-cases').textContent = stats.total;
                document.getElementById('active-cases').textContent = stats.active;
                document.getElementById('recovered-cases').textContent = stats.recovered;
                document.getElementById('deceased-cases').textContent = stats.deceased;
            } catch (error) {
                console.error('Error loading stats:', error);
                // Fallback to sample data
                document.getElementById('total-cases').textContent = '11';
                document.getElementById('active-cases').textContent = '4';
                document.getElementById('recovered-cases').textContent = '5';
                document.getElementById('deceased-cases').textContent = '1';
            }
        }
        
        // Load stats
        console.log('Loading stats...');
        loadStats();
        
        // KMeans Clustering Algorithm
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
        
        // Clustering functionality
        document.querySelector('.bg-orange-500').addEventListener('click', function() {
            const method = document.querySelector('select').value;
            const button = this;
            const originalText = button.textContent;
            
            button.textContent = 'Memproses...';
            button.disabled = true;
            
            // Clear existing markers
            map.eachLayer(layer => {
                if (layer instanceof L.CircleMarker) {
                    map.removeLayer(layer);
                }
            });
            
            // Perform clustering
            setTimeout(() => {
                let clusteredData = [];
                
                if (mapData.length > 0) {
                    // Use real data for clustering
                    clusteredData = kMeansClustering(mapData, 3);
                } else {
                    // Use sample data
                    const sampleData = [
                        { lat: 5.1794, lng: 97.1414, name: 'Lhokseumawe', cases: 45, status: 'active' },
                        { lat: 5.2, lng: 97.1, name: 'Banda Aceh', cases: 32, status: 'recovered' },
                        { lat: 5.15, lng: 97.2, name: 'Langsa', cases: 28, status: 'treatment' },
                        { lat: 5.1, lng: 97.0, name: 'Aceh Timur', cases: 19, status: 'active' },
                        { lat: 5.25, lng: 97.3, name: 'Aceh Tengah', cases: 15, status: 'recovered' }
                    ];
                    clusteredData = kMeansClustering(sampleData, 3);
                }
                
                // Add cluster visualization
                const clusterColors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#feca57'];
                
                clusteredData.forEach((location, index) => {
                    const marker = L.circleMarker([location.lat, location.lng], {
                        radius: Math.max(8, (location.cases || 1) * 2),
                        fillColor: clusterColors[location.cluster],
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                    
                    marker.bindPopup(`
                        <div class="p-2">
                            <h3 class="font-bold">${location.name || 'Lokasi'}</h3>
                            <p>Kasus TBC: ${location.cases || 1}</p>
                            <p class="text-sm text-gray-600">Cluster: ${location.cluster + 1}</p>
                            <p class="text-xs text-gray-500">Jarak ke centroid: ${location.distance?.toFixed(2) || 'N/A'}</p>
                        </div>
                    `);
                });
                
                // Add cluster centroids
                const centroids = [];
                for (let i = 0; i < 3; i++) {
                    const clusterPoints = clusteredData.filter(p => p.cluster === i);
                    if (clusterPoints.length > 0) {
                        const avgLat = clusterPoints.reduce((sum, p) => sum + p.lat, 0) / clusterPoints.length;
                        const avgLng = clusterPoints.reduce((sum, p) => sum + p.lng, 0) / clusterPoints.length;
                        centroids.push({ lat: avgLat, lng: avgLng, cluster: i });
                    }
                }
                
                centroids.forEach(centroid => {
                    L.marker([centroid.lat, centroid.lng], {
                        icon: L.divIcon({
                            className: 'cluster-centroid',
                            html: `<div style="background-color: ${clusterColors[centroid.cluster]}; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                            iconSize: [20, 20],
                            iconAnchor: [10, 10]
                        })
                    }).addTo(map).bindPopup(`
                        <div class="p-2">
                            <h3 class="font-bold">Centroid Cluster ${centroid.cluster + 1}</h3>
                            <p class="text-sm">Pusat klaster</p>
                        </div>
                    `);
                });
                
                button.textContent = originalText;
                button.disabled = false;
                
                // Show success message with cluster info
                const clusterCounts = [0, 0, 0];
                clusteredData.forEach(point => clusterCounts[point.cluster]++);
                
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                notification.innerHTML = `
                    <div>
                        <p class="font-bold">Klasterisasi ${method} berhasil!</p>
                        <p class="text-sm">Cluster 1: ${clusterCounts[0]} titik</p>
                        <p class="text-sm">Cluster 2: ${clusterCounts[1]} titik</p>
                        <p class="text-sm">Cluster 3: ${clusterCounts[2]} titik</p>
                    </div>
                `;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 5000);
            }, 1500);
        });
        
        // Prediction functionality
        document.querySelector('.bg-blue-500').addEventListener('click', function() {
            const model = document.querySelector('select').value;
            const months = document.querySelector('input[type="number"]').value;
            const button = this;
            const originalText = button.textContent;
            
            button.textContent = 'Memprediksi...';
            button.disabled = true;
            
            // Simulate prediction process
            setTimeout(() => {
                // Generate prediction data
                const currentData = [45, 52, 38, 61, 55, 48, 42, 39, 44, 51, 47, 43];
                const predictions = [];
                for (let i = 0; i < months; i++) {
                    predictions.push(Math.floor(Math.random() * 20) + 30);
                }
                
                // Update chart with predictions
                const chart = Chart.getChart('monthlyTrendChart');
                chart.data.datasets.push({
                    label: 'Prediksi',
                    data: [...Array(12).fill(null), ...predictions],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: false,
                    borderDash: [5, 5],
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                });
                chart.update();
                
                button.textContent = originalText;
                button.disabled = false;
                
                // Show prediction results
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-blue-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                notification.innerHTML = `
                    <div>
                        <p class="font-bold">Prediksi Berhasil!</p>
                        <p class="text-sm">Model: ${model}</p>
                        <p class="text-sm">Periode: ${months} bulan ke depan</p>
                    </div>
                `;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 4000);
            }, 1500);
        });
        
        // Number input controls
        document.querySelectorAll('.bg-gray-200').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input[type="number"]');
                const isUp = this.textContent === '▲';
                const currentValue = parseInt(input.value);
                const newValue = isUp ? currentValue + 1 : Math.max(1, currentValue - 1);
                input.value = newValue;
            });
        });
    </script>
</body>
</html>
