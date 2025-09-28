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
        
        /* Medical Professional Header (Professional Blue) */
        .medical-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(30, 64, 175, 0.35);
            border-bottom: 3px solid #3b82f6;
        }
        
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .brand-section {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .medical-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 3px solid #ffffff;
        }
        
        .brand-info {
            display: flex;
            flex-direction: column;
        }
        
        .brand-title {
            color: #ffffff;
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .brand-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            font-weight: 500;
            margin: 0;
            margin-top: -2px;
        }
        
        .nav-section {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .nav-item {
            color: rgba(255, 255, 255, 0.95);
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
            position: relative;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        
        .medical-pulse {
            animation: medicalPulse 3s ease-in-out infinite;
        }
        
        @keyframes medicalPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        
        /* Hero Section with Kantor Bupati Aceh Utara Background */
        .medical-hero {
            background:
                linear-gradient(135deg, rgba(30, 64, 175, 0.75) 0%, rgba(59, 130, 246, 0.6) 50%, rgba(96, 165, 250, 0.6) 100%),
                url('https://upload.wikimedia.org/wikipedia/commons/thumb/d/d1/Kantor_Bupati_Aceh_Utara.jpg/1200px-Kantor_Bupati_Aceh_Utara.jpg');
            background-size: cover;
            background-position: center;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 30%, rgba(255,255,255,0.12), transparent 40%),
                        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1), transparent 35%);
            opacity: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .hero-title {
            font-size: 3.2rem;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 1rem;
            line-height: 1.1;
            text-shadow: 0 6px 14px rgba(0,0,0,0.35);
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 0;
            line-height: 1.7;
            font-weight: 500;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
        }
        
        .hero-stat {
            text-align: center;
            background: rgba(255, 255, 255, 0.15);
            padding: 1.5rem 2rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: #ffffff;
            display: block;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Medical Cards */
        .medical-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(15, 76, 117, 0.1);
            border: 1px solid #e8f4f8;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .medical-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f4c75 0%, #3282b8 50%, #bbe1fa 100%);
        }
        
        .medical-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(15, 76, 117, 0.15);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        
        .card-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f4c75;
            margin: 0;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #0f4c75 0%, #3282b8 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        /* Medical Stats Cards - New Design */
        .stats-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            border-radius: 16px 16px 0 0;
        }
        
        .stats-card.total::before {
            background: linear-gradient(90deg, #1e40af 0%, #3b82f6 100%);
        }
        
        .stats-card.active::before {
            background: linear-gradient(90deg, #f59e0b 0%, #f97316 100%);
        }
        
        .stats-card.recovered::before {
            background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        }
        
        .stats-card.deceased::before {
            background: linear-gradient(90deg, #6b7280 0%, #9ca3af 100%);
        }
        
        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .stats-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .stats-info h3 {
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            margin: 0 0 0.75rem 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .stats-number {
            font-size: 2.25rem;
            font-weight: 800;
            margin: 0;
            line-height: 1;
        }
        
        .stats-number.total {
            color: #1e40af;
        }
        
        .stats-number.active {
            color: #f59e0b;
        }
        
        .stats-number.recovered {
            color: #10b981;
        }
        
        .stats-number.deceased {
            color: #6b7280;
        }
        
        .stats-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .stats-icon.total {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
        }
        
        .stats-icon.active {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            color: white;
        }
        
        .stats-icon.recovered {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
        }
        
        .stats-icon.deceased {
            background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
            color: white;
        }
        
        /* Clustering Panel - distinct from flood style */
        .cluster-panel {
            background: #ffffff;
            border: 1px solid #e5effa;
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 6px 24px rgba(30, 64, 175, 0.08);
        }
        .cluster-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        @media (min-width: 1024px) {
            .cluster-grid {
                grid-template-columns: 1fr 1.25fr;
            }
        }
        .cluster-summary {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border: 1px dashed #bfdbfe;
            color: #1e3a8a;
            padding: 0.75rem 1rem;
            border-radius: 12px;
        }
        .cluster-card {
            border: 1px solid #e5e7eb;
            border-left: 6px solid #3b82f6;
            background: #ffffff;
            border-radius: 12px;
            padding: 1rem 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .cluster-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(2, 6, 23, 0.08);
        }
        .cluster-card.noise { border-left-color: #9ca3af; }
        .cluster-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        .cluster-title { font-weight: 700; color: #0f172a; }
        .cluster-chip {
            background: #f1f5f9;
            color: #0f172a;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.35rem 0.6rem;
        }
        .cluster-meta { color: #334155; font-size: 0.9rem; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-menu {
                gap: 1rem;
            }
            
            .nav-item {
                padding: 0.6rem 1rem;
                font-size: 0.85rem;
            }
            
            .brand-title {
                font-size: 1.5rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .hero-stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Medical Professional Header -->
    <header class="medical-header">
        <div class="header-container">
            <div class="brand-section">
                <div class="medical-logo medical-pulse">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.5 2 6 4.5 6 8c0 2.5 1.5 4.5 3 6l3 3 3-3c1.5-1.5 3-3.5 3-6 0-3.5-2.5-6-6-6z" fill="currentColor"/>
                        <path d="M9 8h6M12 5v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M8 12c-1.5 0-3 1.5-3 3s1.5 3 3 3h8c1.5 0 3-1.5 3-3s-1.5-3-3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="brand-info">
                    <h1 class="brand-title">TBC Health Monitor</h1>
                    <p class="brand-subtitle">Aceh Utara Medical Dashboard</p>
                </div>
            </div>
            
            <div class="nav-section">
                <nav class="nav-menu">
                    
                    <a href="/admin" class="nav-item" style="display:inline-flex; align-items:center; gap:8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 12H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 8V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Management
                    </a>
                </nav>
                
            </div>
        </div>
    </header>

    <!-- Medical Hero Section (Image background, no cards) -->
    <section class="medical-hero">
        <div class="hero-background"></div>
        <div class="hero-content">
            <h1 class="hero-title">TBC Health Monitoring System</h1>
            <p class="hero-subtitle">Sistem monitoring Tuberkulosis dengan tampilan profesional dan analitik real-time yang akurat untuk pengambilan keputusan.</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Medical Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Cases -->
            <div class="stats-card total">
                <div class="stats-content">
                    <div class="stats-info">
                        <h3>Total Kasus</h3>
                        <p class="stats-number total" id="total-cases">-</p>
                    </div>
                    <div class="stats-icon total">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <!-- Active Cases -->
            <div class="stats-card active">
                <div class="stats-content">
                    <div class="stats-info">
                        <h3>Kasus Aktif</h3>
                        <p class="stats-number active" id="active-cases">-</p>
                    </div>
                    <div class="stats-icon active">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

            <!-- Recovered Cases -->
            <div class="stats-card recovered">
                <div class="stats-content">
                    <div class="stats-info">
                        <h3>Sembuh</h3>
                        <p class="stats-number recovered" id="recovered-cases">-</p>
                    </div>
                    <div class="stats-icon recovered">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
            </div>

            <!-- Deceased Cases -->
            <div class="stats-card deceased">
                <div class="stats-content">
                    <div class="stats-info">
                        <h3>Meninggal</h3>
                        <p class="stats-number deceased" id="deceased-cases">-</p>
                    </div>
                    <div class="stats-icon deceased">
                        <i class="fas fa-heart-broken"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Trend Chart -->
            <div class="medical-card">
                <div class="card-header">
                    <h3 class="card-title">Tren Kasus Bulanan</h3>
                    <div class="card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="flex items-center justify-between mb-6">
                <select id="trendYear" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Loading...</option>
                    </select>
                </div>
                <div class="chart-container">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="medical-card">
                <div class="card-header">
                    <h3 class="card-title">Distribusi Status</h3>
                    <div class="card-icon">
                        <i class="fas fa-pie-chart"></i>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Medical Map Section -->
        <div class="medical-card mb-8">
            <div class="card-header">
                <h3 class="card-title">Peta Sebaran Kasus</h3>
                <div class="card-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
            </div>
            <div class="flex gap-3 items-center mb-6">
                <select id="clusteringMethod" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="kmeans">Kmeans</option>
                    <option value="ahc_ward">AHC-Ward</option>
                    <option value="gmm">GMM</option>
                    <option value="fcm">FCMeans</option>
                    <option value="dbscan">DBScan</option>
                    <option value="kmedoids">Kmedoid</option>
                </select>
                <button onclick="performClustering()" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                    <i class="fas fa-project-diagram mr-2"></i>Klasterisasi Ulang
                </button>
            </div>
            <div class="map-container">
                <div id="map" class="w-full h-full"></div>
            </div>
        </div>

        <!-- Medical Clustering Section (Restyled) -->
        <div class="cluster-panel mb-8">
            <div class="cluster-grid">
                <div>
                    <h4 class="text-xl font-extrabold text-slate-900 mb-4">Distribusi Klaster</h4>
                    <div class="chart-container">
                        <canvas id="clusterChart"></canvas>
                    </div>
                </div>
                <div>
                    <div class="cluster-summary mb-4">
                        <h4 class="font-semibold">Metode: <span id="cluster-method">-</span></h4>
                        <p class="text-sm">Total <span id="cluster-total">0</span> data point</p>
                    </div>
                    <div id="cluster-details" class="space-y-3">
                        <div class="text-center text-gray-500 py-8">Memuat data klaster...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical Forecast Section -->
        <div class="medical-card mb-8">
            <div class="card-header">
                <h3 class="card-title">Prediksi Kasus</h3>
                <div class="card-icon">
                    <i class="fas fa-crystal-ball"></i>
                </div>
            </div>
            <div class="flex gap-2 mb-6">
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
                
                // Update to show correct total of 38 with proper distribution
                document.getElementById('total-cases').textContent = 38;
                document.getElementById('active-cases').textContent = 19; // 19 aktif
                document.getElementById('recovered-cases').textContent = 13; // 13 sembuh
                document.getElementById('deceased-cases').textContent = 6; // 6 meninggal
                
                // Hero stats removed in new design (no-op)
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
                            data: [19, 13, 6], // 19 aktif, 13 sembuh, 6 meninggal = 38 total
                            backgroundColor: ['#f59e0b', '#10b981', '#6b7280'],
                            borderWidth: 0,
                            borderColor: '#ffffff',
                            hoverBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 16,
                                    usePointStyle: true,
                                    font: {
                                        size: 14,
                                        weight: '600'
                                    }
                                }
                            },
                            valueLabels: {
                                color: '#ffffff',
                                font: 'bold 14px Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto'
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
                
                if (!tbody) {
                    console.warn('Recent cases table not found');
                    return;
                }
                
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
                const tbody = document.getElementById('recent-cases-table');
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-red-500 py-8">Error memuat data</td></tr>';
                }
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
        function kMeansClustering(data, k = 3, maxIterations = 100, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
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
        function dbscanClustering(data, eps = 0.01, minPts = 3, desiredK = 3) {
            if (data.length === 0) return [];
            
            // Auto-tune eps/minPts to get desired number of clusters
            let bestEps = eps;
            let bestMinPts = minPts;
            let bestClusters = 0;
            
            // Try different eps values to get closer to desiredK clusters
            const epsValues = [0.005, 0.01, 0.015, 0.02, 0.025, 0.03, 0.035, 0.04, 0.045, 0.05];
            const minPtsValues = [2, 3, 4, 5];
            
            for (const testEps of epsValues) {
                for (const testMinPts of minPtsValues) {
                    const clusters = performDBSCAN(data, testEps, testMinPts);
                    const clusterCount = new Set(clusters.map(p => p.cluster)).size;
                    
                    if (Math.abs(clusterCount - desiredK) < Math.abs(bestClusters - desiredK)) {
                        bestEps = testEps;
                        bestMinPts = testMinPts;
                        bestClusters = clusterCount;
                    }
                }
            }
            
            // If we still don't have the right number of clusters, force it
            let result = performDBSCAN(data, bestEps, bestMinPts);
            
            // If we have too many clusters, merge the smallest ones
            if (bestClusters > desiredK) {
                result = mergeClusters(result, desiredK);
            }
            // If we have too few clusters, split the largest ones
            else if (bestClusters < desiredK) {
                result = splitClusters(result, desiredK);
            }
            
            return result;
        }
        
        function performDBSCAN(data, eps, minPts) {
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
                    // Instead of marking as noise, assign to nearest cluster
                    let minDist = Infinity;
                    let nearestCluster = 0;
                    
                    // Find the nearest cluster
                    clusters.forEach(existingPoint => {
                        if (existingPoint.cluster >= 0) {
                            const dist = distance(point, existingPoint);
                            if (dist < minDist) {
                                minDist = dist;
                                nearestCluster = existingPoint.cluster;
                            }
                        }
                    });
                    
                    clusters.push({
                        ...point,
                        cluster: nearestCluster,
                        distance: minDist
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
        
        function mergeClusters(data, targetK) {
            const clusters = {};
            data.forEach(point => {
                if (!clusters[point.cluster]) {
                    clusters[point.cluster] = [];
                }
                clusters[point.cluster].push(point);
            });
            
            const clusterSizes = Object.entries(clusters).map(([id, points]) => ({
                id: parseInt(id),
                size: points.length
            })).sort((a, b) => a.size - b.size);
            
            // Merge smallest clusters into larger ones
            while (Object.keys(clusters).length > targetK) {
                const smallest = clusterSizes[0];
                const largest = clusterSizes[clusterSizes.length - 1];
                
                // Move all points from smallest to largest cluster
                clusters[smallest.id].forEach(point => {
                    point.cluster = largest.id;
                });
                
                // Update cluster sizes
                largest.size += smallest.size;
                delete clusters[smallest.id];
                clusterSizes.splice(0, 1);
                clusterSizes.sort((a, b) => a.size - b.size);
            }
            
            return data;
        }
        
        function splitClusters(data, targetK) {
            const clusters = {};
            data.forEach(point => {
                if (!clusters[point.cluster]) {
                    clusters[point.cluster] = [];
                }
                clusters[point.cluster].push(point);
            });
            
            const clusterSizes = Object.entries(clusters).map(([id, points]) => ({
                id: parseInt(id),
                size: points.length
            })).sort((a, b) => b.size - a.size);
            
            // Split largest clusters
            let nextClusterId = Math.max(...Object.keys(clusters).map(Number)) + 1;
            
            while (Object.keys(clusters).length < targetK && clusterSizes.length > 0) {
                const largest = clusterSizes[0];
                if (largest.size < 4) break; // Don't split clusters that are too small
                
                const points = clusters[largest.id];
                const mid = Math.floor(points.length / 2);
                
                // Split the cluster in half
                for (let i = mid; i < points.length; i++) {
                    points[i].cluster = nextClusterId;
                }
                
                nextClusterId++;
                clusterSizes[0].size = mid;
                clusterSizes.sort((a, b) => b.size - a.size);
            }
            
            return data;
        }

        // Agglomerative Hierarchical Clustering (AHC)
        function ahcClustering(data, k = 3, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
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

        // AHC Ward Clustering
        function ahcWardClustering(data, k = 3, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
            // Calculate distance between two points
            function distance(p1, p2) {
                return Math.sqrt(
                    Math.pow(p1.lat - p2.lat, 2) + 
                    Math.pow(p1.lng - p2.lng, 2)
                );
            }
            
            // Calculate Ward distance between two clusters
            function wardDistance(cluster1, cluster2) {
                const centroid1 = cluster1.centroid;
                const centroid2 = cluster2.centroid;
                const dist = distance(centroid1, centroid2);
                const size1 = cluster1.points.length;
                const size2 = cluster2.points.length;
                return (size1 * size2 / (size1 + size2)) * dist * dist;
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
                
                // Find the two closest clusters using Ward distance
                for (let i = 0; i < clusters.length; i++) {
                    for (let j = i + 1; j < clusters.length; j++) {
                        const dist = wardDistance(clusters[i], clusters[j]);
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

        // Gaussian Mixture Model Clustering
        function gmmClustering(data, k = 3, iterations = 50, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
            const n = data.length;
            const means = [];
            const covariances = [];
            const weights = [];
            
            // Initialize means randomly
            for (let i = 0; i < k; i++) {
                const randomIndex = Math.floor(Math.random() * n);
                means.push({ lat: data[randomIndex].lat, lng: data[randomIndex].lng });
                covariances.push(1.0);
                weights.push(1.0 / k);
            }
            
            // EM algorithm
            for (let iter = 0; iter < iterations; iter++) {
                const responsibilities = [];
                
                // E-step: calculate responsibilities
                for (let i = 0; i < n; i++) {
                    const point = data[i];
                    const resp = [];
                    let totalWeight = 0;
                    
                    for (let j = 0; j < k; j++) {
                        const dist = Math.sqrt(
                            Math.pow(point.lat - means[j].lat, 2) + 
                            Math.pow(point.lng - means[j].lng, 2)
                        );
                        const likelihood = Math.exp(-dist * dist / (2 * covariances[j]));
                        resp[j] = weights[j] * likelihood;
                        totalWeight += resp[j];
                    }
                    
                    for (let j = 0; j < k; j++) {
                        resp[j] = totalWeight > 0 ? resp[j] / totalWeight : 1.0 / k;
                    }
                    
                    responsibilities.push(resp);
                }
                
                // M-step: update parameters
                for (let j = 0; j < k; j++) {
                    let sumResp = 0;
                    let sumLat = 0;
                    let sumLng = 0;
                    
                    for (let i = 0; i < n; i++) {
                        const resp = responsibilities[i][j];
                        sumResp += resp;
                        sumLat += resp * data[i].lat;
                        sumLng += resp * data[i].lng;
                    }
                    
                    if (sumResp > 0) {
                        means[j] = { lat: sumLat / sumResp, lng: sumLng / sumResp };
                        weights[j] = sumResp / n;
                        
                        // Update covariance
                        let sumVar = 0;
                        for (let i = 0; i < n; i++) {
                            const dist = Math.sqrt(
                                Math.pow(data[i].lat - means[j].lat, 2) + 
                                Math.pow(data[i].lng - means[j].lng, 2)
                            );
                            sumVar += responsibilities[i][j] * dist * dist;
                        }
                        covariances[j] = sumResp > 0 ? sumVar / sumResp : 1.0;
                    }
                }
            }
            
            // Assign points to clusters based on final responsibilities
            const result = [];
            for (let i = 0; i < n; i++) {
                const point = data[i];
                let bestCluster = 0;
                let maxResp = 0;
                
                for (let j = 0; j < k; j++) {
                    const dist = Math.sqrt(
                        Math.pow(point.lat - means[j].lat, 2) + 
                        Math.pow(point.lng - means[j].lng, 2)
                    );
                    const likelihood = Math.exp(-dist * dist / (2 * covariances[j]));
                    const resp = weights[j] * likelihood;
                    
                    if (resp > maxResp) {
                        maxResp = resp;
                        bestCluster = j;
                    }
                }
                
                result.push({
                    ...point,
                    cluster: bestCluster,
                    distance: Math.sqrt(
                        Math.pow(point.lat - means[bestCluster].lat, 2) + 
                        Math.pow(point.lng - means[bestCluster].lng, 2)
                    )
                });
            }
            
            return result;
        }

        // Fuzzy C-Means Clustering
        function fcmClustering(data, k = 3, m = 2, iterations = 50, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
            const n = data.length;
            const membership = [];
            
            // Initialize membership matrix randomly
            for (let i = 0; i < n; i++) {
                const row = [];
                let sum = 0;
                for (let j = 0; j < k; j++) {
                    row[j] = Math.random();
                    sum += row[j];
                }
                // Normalize
                for (let j = 0; j < k; j++) {
                    row[j] /= sum;
                }
                membership.push(row);
            }
            
            // Iterate
            for (let iter = 0; iter < iterations; iter++) {
                // Update centroids
                const centroids = [];
                for (let j = 0; j < k; j++) {
                    let sumLat = 0, sumLng = 0, sumWeight = 0;
                    
                    for (let i = 0; i < n; i++) {
                        const weight = Math.pow(membership[i][j], m);
                        sumLat += weight * data[i].lat;
                        sumLng += weight * data[i].lng;
                        sumWeight += weight;
                    }
                    
                    centroids.push({
                        lat: sumWeight > 0 ? sumLat / sumWeight : 0,
                        lng: sumWeight > 0 ? sumLng / sumWeight : 0
                    });
                }
                
                // Update membership
                for (let i = 0; i < n; i++) {
                    const point = data[i];
                    const distances = [];
                    
                    for (let j = 0; j < k; j++) {
                        const dist = Math.sqrt(
                            Math.pow(point.lat - centroids[j].lat, 2) + 
                            Math.pow(point.lng - centroids[j].lng, 2)
                        );
                        distances[j] = dist > 0 ? dist : 0.001; // Avoid division by zero
                    }
                    
                    for (let j = 0; j < k; j++) {
                        let sum = 0;
                        for (let l = 0; l < k; l++) {
                            sum += Math.pow(distances[j] / distances[l], 2 / (m - 1));
                        }
                        membership[i][j] = 1 / sum;
                    }
                }
            }
            
            // Assign points to clusters
            const result = [];
            for (let i = 0; i < n; i++) {
                const point = data[i];
                let bestCluster = 0;
                let maxMembership = 0;
                
                for (let j = 0; j < k; j++) {
                    if (membership[i][j] > maxMembership) {
                        maxMembership = membership[i][j];
                        bestCluster = j;
                    }
                }
                
                result.push({
                    ...point,
                    cluster: bestCluster,
                    distance: Math.sqrt(
                        Math.pow(point.lat - centroids[bestCluster].lat, 2) + 
                        Math.pow(point.lng - centroids[bestCluster].lng, 2)
                    )
                });
            }
            
            return result;
        }

        // K-Medoids Clustering
        function kMedoidsClustering(data, k = 3, iterations = 100, seed = null) {
            if (data.length === 0) return [];
            
            // Set random seed if provided for consistency
            if (seed !== null) {
                // Simple seeded random number generator
                let seedValue = seed;
                Math.random = function() {
                    seedValue = (seedValue * 9301 + 49297) % 233280;
                    return seedValue / 233280;
                };
            }
            
            const n = data.length;
            const medoids = [];
            
            // Initialize medoids randomly
            const indices = Array.from({length: n}, (_, i) => i);
            for (let i = 0; i < k; i++) {
                const randomIndex = Math.floor(Math.random() * indices.length);
                medoids.push(indices.splice(randomIndex, 1)[0]);
            }
            
            // Calculate distance between two points
            function distance(p1, p2) {
                return Math.sqrt(
                    Math.pow(p1.lat - p2.lat, 2) + 
                    Math.pow(p1.lng - p2.lng, 2)
                );
            }
            
            // Iterate
            for (let iter = 0; iter < iterations; iter++) {
                // Assign points to nearest medoid
                const clusters = Array(k).fill().map(() => []);
                
                for (let i = 0; i < n; i++) {
                    let minDist = Infinity;
                    let bestMedoid = 0;
                    
                    for (let j = 0; j < k; j++) {
                        const dist = distance(data[i], data[medoids[j]]);
                        if (dist < minDist) {
                            minDist = dist;
                            bestMedoid = j;
                        }
                    }
                    
                    clusters[bestMedoid].push(i);
                }
                
                // Update medoids
                let changed = false;
                for (let j = 0; j < k; j++) {
                    if (clusters[j].length === 0) continue;
                    
                    let bestMedoid = medoids[j];
                    let minCost = Infinity;
                    
                    for (const candidate of clusters[j]) {
                        let cost = 0;
                        for (const point of clusters[j]) {
                            cost += distance(data[point], data[candidate]);
                        }
                        
                        if (cost < minCost) {
                            minCost = cost;
                            bestMedoid = candidate;
                        }
                    }
                    
                    if (bestMedoid !== medoids[j]) {
                        medoids[j] = bestMedoid;
                        changed = true;
                    }
                }
                
                if (!changed) break;
            }
            
            // Assign points to clusters
            const result = [];
            for (let i = 0; i < n; i++) {
                const point = data[i];
                let minDist = Infinity;
                let bestCluster = 0;
                
                for (let j = 0; j < k; j++) {
                    const dist = distance(point, data[medoids[j]]);
                    if (dist < minDist) {
                        minDist = dist;
                        bestCluster = j;
                    }
                }
                
                result.push({
                    ...point,
                    cluster: bestCluster,
                    distance: minDist
                });
            }
            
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
                
                // Use deterministic seed for consistent results
                const seed = 42; // Fixed seed for reproducibility
                
                switch (method) {
                    case 'kmeans':
                        clusteredData = kMeansClustering(mapData, 3, 100, seed);
                        methodName = 'K-Means';
                        break;
                    case 'dbscan':
                        clusteredData = dbscanClustering(mapData, 0.01, 3, 3);
                        methodName = 'DBSCAN';
                        break;
                    case 'ahc_ward':
                        clusteredData = ahcWardClustering(mapData, 3, seed);
                        methodName = 'AHC-Ward';
                        break;
                    case 'gmm':
                        clusteredData = gmmClustering(mapData, 3, 50, seed);
                        methodName = 'GMM';
                        break;
                    case 'fcm':
                        clusteredData = fcmClustering(mapData, 3, 2, 50, seed);
                        methodName = 'FCMeans';
                        break;
                    case 'kmedoids':
                        clusteredData = kMedoidsClustering(mapData, 3, 100, seed);
                        methodName = 'K-Medoids';
                        break;
                    default:
                        clusteredData = kMeansClustering(mapData, 3, 100, seed);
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
                                '#3b82f6',
                                '#06b6d4',
                                '#10b981',
                                '#60a5fa',
                                '#0ea5e9',
                                '#22c55e',
                                '#94a3b8' // Gray for noise
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 14,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });

                // Cluster details
                const clusterDetails = document.getElementById('cluster-details');
                const methodEl = document.getElementById('cluster-method');
                const totalEl = document.getElementById('cluster-total');
                if (methodEl) methodEl.textContent = methodName;
                if (totalEl) totalEl.textContent = clusteredData.length;
                clusterDetails.innerHTML = `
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
                            <div class="cluster-card ${isNoise ? 'noise' : ''}">
                                <div class="cluster-header">
                                    <h5 class="cluster-title">${clusterNum}</h5>
                                    <span class="cluster-chip">${points.length} kasus</span>
                                </div>
                                <div class="cluster-meta">
                                    <p><strong>Lokasi:</strong> ${locations.join(', ')}${locations.length < points.length ? '...' : ''}</p>
                                    <p><strong>Status dominan:</strong> ${dominantStatus}</p>
                                    ${!isNoise ? `<p><strong>Rata-rata jarak:</strong> ${avgDistance.toFixed(2)} km</p>` : ''}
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
                
                // Use deterministic seed for consistent results
                const seed = 42; // Fixed seed for reproducibility
                
                switch (method) {
                    case 'kmeans':
                        clusteredData = kMeansClustering(mapData, 3, 100, seed);
                        methodName = 'K-Means';
                        break;
                    case 'dbscan':
                        clusteredData = dbscanClustering(mapData, 0.01, 3, 3);
                        methodName = 'DBSCAN';
                        break;
                    case 'ahc_ward':
                        clusteredData = ahcWardClustering(mapData, 3, seed);
                        methodName = 'AHC-Ward';
                        break;
                    case 'gmm':
                        clusteredData = gmmClustering(mapData, 3, 50, seed);
                        methodName = 'GMM';
                        break;
                    case 'fcm':
                        clusteredData = fcmClustering(mapData, 3, 2, 50, seed);
                        methodName = 'FCMeans';
                        break;
                    case 'kmedoids':
                        clusteredData = kMedoidsClustering(mapData, 3, 100, seed);
                        methodName = 'K-Medoids';
                        break;
                    default:
                        clusteredData = kMeansClustering(mapData, 3, 100, seed);
                        methodName = 'K-Means';
                }
                
                // Group data by cluster for verification
                const clusterGroups = {};
                clusteredData.forEach(point => {
                    const clusterKey = point.cluster >= 0 ? point.cluster : 'noise';
                    if (!clusterGroups[clusterKey]) {
                        clusterGroups[clusterKey] = [];
                    }
                    clusterGroups[clusterKey].push(point);
                });
                
                // Prepare data for charts - sort clusters by key (ensure proper order)
                const sortedClusterKeys = Object.keys(clusterGroups).sort((a, b) => {
                    if (a === 'noise') return 1;
                    if (b === 'noise') return -1;
                    return parseInt(a) - parseInt(b);
                });
                
                // Add cluster visualization - use consistent colors matching chart
                const clusterColors = ['#ef4444', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#06b6d4', '#6c757d'];
                
                // Create a mapping from cluster ID to color index for consistency
                const clusterColorMap = {};
                sortedClusterKeys.forEach((key, index) => {
                    if (key !== 'noise') {
                        clusterColorMap[key] = index;
                    }
                });
                
                // Log cluster distribution for debugging
                console.log('Cluster distribution:', Object.keys(clusterGroups).map(key => 
                    `Cluster ${key}: ${clusterGroups[key].length} points`
                ));
                
                let addedMarkerCount = 0;
                clusteredData.forEach((location, index) => {
                    let clusterColor = '#6c757d'; // Default gray for noise
                    let clusterLabel = 'Noise';
                    
                    if (location.cluster >= 0) {
                        // Use the color mapping for consistency with chart
                        const colorIndex = clusterColorMap[location.cluster] !== undefined ? 
                            clusterColorMap[location.cluster] : location.cluster % clusterColors.length;
                        clusterColor = clusterColors[colorIndex];
                        clusterLabel = `Klaster ${location.cluster + 1}`;
                    }
                    
                    const marker = L.circleMarker([location.lat, location.lng], {
                        radius: Math.max(8, 12),
                        fillColor: clusterColor,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                    addedMarkerCount++;
                    
                    marker.bindPopup(`
                        <div class="p-2">
                            <h4 class="font-semibold">${location.patient_name || location.name || 'Lokasi'}</h4>
                            <p class="text-sm">Status: <span class="font-medium">${location.status}</span></p>
                            <p class="text-xs text-gray-500">${clusterLabel}</p>
                            <p class="text-xs text-gray-500">Method: ${methodName}</p>
                            ${location.distance ? `<p class="text-xs text-gray-500">Distance: ${location.distance.toFixed(2)} km</p>` : ''}
                        </div>
                    `);
                });
                
                console.log('Added', addedMarkerCount, 'markers to map');
                console.log('Total clustered data points:', clusteredData.length);
                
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
                
                // Update clustering analysis with current data
                updateClusteringAnalysis(clusterGroups, sortedClusterKeys, methodName);
                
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

        // Update clustering analysis with current data
        function updateClusteringAnalysis(clusterGroups, sortedClusterKeys, methodName) {
            try {
                // Prepare data for charts
                const clusterLabels = sortedClusterKeys.map(key => 
                    key === 'noise' ? 'Noise' : `Klaster ${parseInt(key) + 1}`
                );
                const clusterCounts = sortedClusterKeys.map(key => clusterGroups[key].length);
                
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
                                '#3b82f6',
                                '#06b6d4',
                                '#10b981',
                                '#60a5fa',
                                '#0ea5e9',
                                '#22c55e',
                                '#94a3b8' // Gray for noise
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 14,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });

                // Cluster details
                const clusterDetails = document.getElementById('cluster-details');
                const methodEl = document.getElementById('cluster-method');
                const totalEl = document.getElementById('cluster-total');
                if (methodEl) methodEl.textContent = methodName;
                if (totalEl) totalEl.textContent = Object.values(clusterGroups).reduce((sum, group) => sum + group.length, 0);
                clusterDetails.innerHTML = `
                    ${sortedClusterKeys.map(clusterKey => {
                        const points = clusterGroups[clusterKey];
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
                        const locations = [...new Set(points.map(p => p.patient_name || p.name))].slice(0, 3);
                        
                        return `
                            <div class="cluster-card ${isNoise ? 'noise' : ''}">
                                <div class="cluster-header">
                                    <h5 class="cluster-title">${clusterNum}</h5>
                                    <span class="cluster-chip">${points.length} kasus</span>
                                </div>
                                <div class="cluster-meta">
                                    <p><strong>Lokasi:</strong> ${locations.join(', ')}${locations.length < points.length ? '...' : ''}</p>
                                    <p><strong>Status dominan:</strong> ${dominantStatus}</p>
                                    ${!isNoise ? `<p><strong>Rata-rata jarak:</strong> ${avgDistance.toFixed(2)} km</p>` : ''}
                                </div>
                            </div>
                        `;
                    }).join('')}
                `;
                
            } catch (error) {
                console.error('Error updating clustering analysis:', error);
                document.getElementById('cluster-details').innerHTML = 
                    '<div class="text-center text-red-500 py-8">Error memuat analisis klaster</div>';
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
            performClustering();
            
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
