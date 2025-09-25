<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TBC Monitor</title>
    <link rel="stylesheet" href="{{ asset('adminhub/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <header>
        <div class="header-content">
            <a href="/" class="logo">
                <i class="fas fa-chart-line mr-2"></i>TBC Monitor
            </a>
            <div class="nav-links">
                <a href="/dashboard">
                    <i class="fas fa-chart-bar mr-1"></i>Dashboard
                </a>
                <a href="/admin/management">
                    <i class="fas fa-database mr-1"></i>Manajemen Data
                </a>
                <a href="/admin">
                    <i class="fas fa-cog mr-1"></i>Admin Panel
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left: 1rem;">
                    @csrf
                    <button type="submit" class="btn" style="background: #ef4444; color: #fff; padding: 0.5rem 0.75rem; border-radius: 6px;">
                        <i class="fas fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-content">
            <div class="menu-group">
                <h3>Menu Utama</h3>
                <a href="/admin" class="menu-item active">
                    <i class="fas fa-chart-pie"></i>
                    Dashboard
                </a>
                <a href="/admin/management" class="menu-item">
                    <i class="fas fa-database"></i>
                    Manajemen Data
                </a>
            </div>
            <div class="menu-group">
                <h3>Navigasi</h3>
                <a href="/dashboard" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    Dashboard Utama
                </a>
                <a href="/" class="menu-item">
                    <i class="fas fa-home"></i>
                    Landing Page
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Welcome Section -->
        <div class="card">
            <h3>
                <i class="fas fa-tachometer-alt"></i>
                Dashboard Admin
            </h3>
            <p class="text-gray-600">Selamat datang di panel administrasi TBC Monitor. Kelola data kasus TBC dengan mudah dan efisien.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-label">Total Kasus</div>
                    <div class="stat-value" id="total-cases">-</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);">
                <div class="stat-content">
                    <div class="stat-label">Kasus Aktif</div>
                    <div class="stat-value" id="active-cases">-</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="stat-content">
                    <div class="stat-label">Sembuh</div>
                    <div class="stat-value" id="recovered-cases">-</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-heart"></i>
                </div>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg, #6b7280 0%, #374151 100%);">
                <div class="stat-content">
                    <div class="stat-label">Meninggal</div>
                    <div class="stat-value" id="deceased-cases">-</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-heart-broken"></i>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Monthly Trend Chart -->
            <div class="card">
                <h3>
                    <i class="fas fa-chart-line"></i>
                    Tren Kasus Bulanan
                </h3>
                <div class="flex items-center justify-between mb-4">
                    <p class="text-gray-600">Grafik perkembangan kasus per bulan</p>
                    <select id="trendYear" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Loading...</option>
                    </select>
                </div>
                <div style="height: 300px;">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="card">
                <h3>
                    <i class="fas fa-chart-pie"></i>
                    Distribusi Status
                </h3>
                <p class="text-gray-600 mb-4">Persentase kasus berdasarkan status</p>
                <div style="height: 300px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Cases Table -->
        <div class="card">
            <div class="table-header">
                <h3>
                    <i class="fas fa-list"></i>
                    Kasus Terbaru
                </h3>
                <div class="table-actions">
                    <a href="/admin/management" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>Kelola Data
                    </a>
                </div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>Status</th>
                            <th>Kecamatan</th>
                            <th>Tanggal Diagnosis</th>
                        </tr>
                    </thead>
                    <tbody id="recent-cases-table">
                        <tr>
                            <td colspan="4" class="text-center text-gray-500">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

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
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-gray-500">Tidak ada data kasus</td></tr>';
                    return;
                }
                
                tbody.innerHTML = cases.map(caseData => `
                    <tr>
                        <td class="font-medium">${caseData.patient_name}</td>
                        <td><span class="status ${caseData.status}">${caseData.status}</span></td>
                        <td>${caseData.subdistrict || '-'}</td>
                        <td>${caseData.diagnosis_date || '-'}</td>
                    </tr>
                `).join('');
            } catch (error) {
                console.error('Error loading recent cases:', error);
                document.getElementById('recent-cases-table').innerHTML = 
                    '<tr><td colspan="4" class="text-center text-red-500">Error memuat data</td></tr>';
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
            
            // Refresh data every 30 seconds
            setInterval(() => {
                loadStats();
                loadRecentCases();
            }, 30000);
        });
    </script>
</body>
</html>