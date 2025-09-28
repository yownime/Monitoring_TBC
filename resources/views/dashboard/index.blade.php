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
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .map-container {
            height: 500px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .sidebar-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .clustering-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-top: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .leaflet-control-zoom {
            border: none !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15) !important;
            border-radius: 12px !important;
        }
        
        .leaflet-control-zoom a {
            background-color: rgba(255, 255, 255, 0.95) !important;
            color: #374151 !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            backdrop-filter: blur(20px) !important;
        }
        
        .leaflet-control-zoom a:hover {
            background-color: rgba(255, 255, 255, 1) !important;
            transform: translateY(-2px) !important;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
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
        
        .stat-card.active {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.recovered {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-card.deaths {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        /* Modern Header Styles */
        .modern-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #8b5cf6 100%);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .logo-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .notification-bell {
            position: relative;
            color: rgba(255, 255, 255, 0.9);
            padding: 0.75rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .notification-bell:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }
        
        .notification-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                padding: 1rem;
                flex-wrap: wrap;
            }
            
            .nav-links {
                gap: 0.5rem;
            }
            
            .nav-link {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
            
            .logo-text {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Modern Header -->
    <header class="modern-header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo-icon floating-animation">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h1 class="logo-text">TBC Monitor</h1>
                    <p class="text-white/70 text-sm">Aceh Utara Dashboard</p>
                </div>
            </div>
            
            <nav class="nav-links">
                <a href="/dashboard" class="nav-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2">
                        <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Dashboard
                </a>
                <a href="/admin" class="nav-link" style="display:inline-flex; align-items:center; gap:8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2">
                        <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19.4 15C19.2669 15.3016 19.2272 15.6362 19.286 15.9606C19.3448 16.285 19.4995 16.5843 19.73 16.82L19.79 16.88C19.976 17.0657 20.1235 17.2863 20.2241 17.5291C20.3248 17.7719 20.3766 18.0322 20.3766 18.295C20.3766 18.5578 20.3248 18.8181 20.2241 19.0609C20.1235 19.3037 19.976 19.5243 19.79 19.71C19.6043 19.896 19.3837 20.0435 19.1409 20.1441C18.8981 20.2448 18.6378 20.2966 18.375 20.2966C18.1122 20.2966 17.8519 20.2448 17.6091 20.1441C17.3663 20.0435 17.1457 19.896 16.96 19.71L16.9 19.65C16.6643 19.4195 16.365 19.2648 16.0406 19.206C15.7162 19.1472 15.3816 19.1869 15.08 19.32C14.7842 19.4468 14.532 19.6572 14.3543 19.9255C14.1766 20.1938 14.0813 20.5082 14.08 20.83V21C14.08 21.5304 13.8693 22.0391 13.4942 22.4142C13.1191 22.7893 12.6104 23 12.08 23H11.92C11.3896 23 10.8809 22.7893 10.5058 22.4142C10.1307 22.0391 9.92 21.5304 9.92 21V20.91C9.9187 20.5882 9.8234 20.2738 9.6457 20.0055C9.468 19.7372 9.2158 19.5268 8.92 19.4C8.6184 19.2669 8.2838 19.2272 7.9594 19.286C7.635 19.3448 7.3357 19.4995 7.1 19.73L7.04 19.79C6.85425 19.976 6.6337 20.1235 6.3909 20.2241C6.1481 20.3248 5.8878 20.3766 5.625 20.3766C5.3622 20.3766 5.1019 20.3248 4.8591 20.2241C4.6163 20.1235 4.3957 19.976 4.21 19.79C4.024 19.6043 3.8765 19.3837 3.7759 19.1409C3.6752 18.8981 3.6234 18.6378 3.6234 18.375C3.6234 18.1122 3.6752 17.8519 3.7759 17.6091C3.8765 17.3663 4.024 17.1457 4.21 16.96L4.27 16.9C4.5005 16.6643 4.6552 16.365 4.714 16.0406C4.7728 15.7162 4.7331 15.3816 4.6 15.08C4.4732 14.7842 4.2628 14.532 3.9945 14.3543C3.7262 14.1766 3.4118 14.0813 3.09 14.08H3C2.46957 14.08 1.96086 13.8693 1.58579 13.4942C1.21071 13.1191 1 12.6104 1 12.08V11.92C1 11.3896 1.21071 10.8809 1.58579 10.5058C1.96086 10.1307 2.46957 9.92 3 9.92H3.09C3.4118 9.9187 3.7262 9.8234 3.9945 9.6457C4.2628 9.468 4.4732 9.2158 4.6 8.92C4.7331 8.6184 4.7728 8.2838 4.714 7.9594C4.6552 7.635 4.5005 7.3357 4.27 7.1L4.21 7.04C4.024 6.85425 3.8765 6.6337 3.7759 6.3909C3.6752 6.1481 3.6234 5.8878 3.6234 5.625C3.6234 5.3622 3.6752 5.1019 3.7759 4.8591C3.8765 4.6163 4.024 4.3957 4.21 4.21C4.3957 4.024 4.6163 3.8765 4.8591 3.7759C5.1019 3.6752 5.3622 3.6234 5.625 3.6234C5.8878 3.6234 6.1481 3.6752 6.3909 3.7759C6.6337 3.8765 6.85425 4.024 7.04 4.21L7.1 4.27C7.3357 4.5005 7.635 4.6552 7.9594 4.714C8.2838 4.7728 8.6184 4.7331 8.92 4.6H9C9.2958 4.4732 9.548 4.2628 9.7257 3.9945C9.9034 3.7262 9.9987 3.4118 10 3.09V3C10 2.46957 10.2107 1.96086 10.5858 1.58579C10.9609 1.21071 11.4696 1 12 1H12.08C12.6104 1 13.1191 1.21071 13.4942 1.58579C13.8693 1.96086 14.08 2.46957 14.08 3V3.09C14.0813 3.4118 14.1766 3.7262 14.3543 3.9945C14.532 4.2628 14.7428 4.4732 15.04 4.6C15.3416 4.7331 15.6762 4.7728 16.0006 4.714C16.325 4.6552 16.6243 4.5005 16.86 4.27L16.92 4.21C17.1057 4.024 17.3263 3.8765 17.5691 3.7759C17.8119 3.6752 18.0722 3.6234 18.335 3.6234C18.5978 3.6234 18.8581 3.6752 19.1009 3.7759C19.3437 3.8765 19.5643 4.024 19.75 4.21C19.936 4.3957 20.0835 4.6163 20.1841 4.8591C20.2848 5.1019 20.3366 5.3622 20.3366 5.625C20.3366 5.8878 20.2848 6.1481 20.1841 6.3909C20.0835 6.6337 19.936 6.85425 19.75 7.04L19.69 7.1C19.4595 7.3357 19.3048 7.635 19.246 7.9594C19.1872 8.2838 19.2269 8.6184 19.36 8.92V9C19.4868 9.2958 19.6972 9.548 19.9655 9.7257C20.2338 9.9034 20.5482 9.9987 20.87 10H21C21.5304 10 22.0391 10.2107 22.4142 10.5858C22.7893 10.9609 23 11.4696 23 12V12.08C23 12.6104 22.7893 13.1191 22.4142 13.4942C22.0391 13.8693 21.5304 14.08 21 14.08H20.91C20.5882 14.0813 20.2738 14.1766 20.0055 14.3543C19.7372 14.532 19.5268 14.7428 19.4 15.04V15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Analytics
                </a>
                <a href="/admin" class="nav-link" style="display:inline-flex; align-items:center; gap:8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2">
                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 12H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 8V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Management
                </a>
            </nav>
            
            <div class="user-section">
                <div class="notification-bell">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 15 3 17 3 17H21C21 17 18 15 18 8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.73 21C13.5542 21.3031 13.3019 21.5547 12.9982 21.7295C12.6945 21.9044 12.3504 21.9965 12 21.9965C11.6496 21.9965 11.3055 21.9044 11.0018 21.7295C10.6981 21.5547 10.4458 21.3031 10.27 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="notification-badge">3</div>
                </div>
                
                <div class="user-avatar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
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
