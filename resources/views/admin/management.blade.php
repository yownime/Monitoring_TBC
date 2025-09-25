<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data - TBC Monitor</title>
    <link rel="stylesheet" href="{{ asset('adminhub/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <!-- Navigation -->
    <header>
        <div class="header-content">
            <a href="/" class="logo">
                <i class="fas fa-chart-line mr-2"></i>TBC Monitor
            </a>
            <!-- <div class="nav-links">
                <a href="/dashboard">
                    <i class="fas fa-chart-bar mr-1"></i>Dashboard
                </a>
                <a href="/admin/management">
                    <i class="fas fa-database mr-1"></i>Manajemen Data
                </a>
                <a href="/admin">
                    <i class="fas fa-cog mr-1"></i>Admin Panel
                </a>
            </div> -->
            <div class="nav-links">
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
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
                <!-- <a href="/admin" class="menu-item">
                    <i class="fas fa-chart-pie"></i>
                    Dashboard
                </a> -->
                <a href="/admin/management" class="menu-item active">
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
                <!-- <a href="/" class="menu-item">
                    <i class="fas fa-home"></i>
                    Landing Page
                </a> -->
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header Section -->
        <div class="card">
            <h3>
                <i class="fas fa-database"></i>
                Manajemen Data Kasus TBC
            </h3>
            <p class="text-gray-600">Kelola data kasus TBC dengan fitur CRUD lengkap dan import/export data.</p>
        </div>

        <!-- Data Management Table -->
        <div class="card">
            <div class="table-header">
                <h3>
                    <i class="fas fa-list"></i>
                    Daftar Kasus
                </h3>
                <div class="table-actions">
                    <a href="{{ route('admin.case.export') }}" class="btn btn-warning">
                        <i class="fas fa-download mr-2"></i>Export CSV
                    </a>
                    <button onclick="document.getElementById('modal-upload').style.display='flex'" class="btn btn-success">
                        <i class="fas fa-upload mr-2"></i>Upload CSV
                    </button>
                    <button onclick="document.getElementById('modal-create').style.display='flex'" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>Tambah Data
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pasien</th>
                            <th>Status</th>
                            <th>Tanggal Diagnosis</th>
                            <th>Kecamatan</th>
                            <th>Kabupaten/Kota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cases as $case)
                            <tr>
                                <td class="font-medium">{{ $case->patient_id }}</td>
                                <td>{{ $case->patient_name }}</td>
                                <td><span class="status {{ $case->status }}">{{ $case->status }}</span></td>
                                <td>{{ $case->diagnosis_date ? $case->diagnosis_date->format('d/m/Y') : '-' }}</td>
                                <td>{{ $case->subdistrict ?? '-' }}</td>
                                <td>{{ $case->district ?? '-' }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <button onclick="editCase({{ $case->id }})" class="btn btn-primary" style="padding: 0.5rem; font-size: 0.75rem;">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.case.delete', $case->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem; font-size: 0.75rem;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-gray-500 py-8">
                                    <i class="fas fa-database text-4xl mb-4 block"></i>
                                    Tidak ada data kasus
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($cases->hasPages())
                <div class="pagination">
                    {{ $cases->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Create -->
    <div id="modal-create" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-plus mr-2"></i>Tambah Kasus
                </h3>
                <button onclick="document.getElementById('modal-create').style.display='none'" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.case.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div class="form-group">
                    <label>Nama Pasien *</label>
                    <input type="text" name="patient_name" required>
                </div>
                <div class="form-group">
                    <label>ID Pasien (Auto-generate jika kosong)</label>
                    <input type="text" name="patient_id" placeholder="TBC001">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir *</label>
                    <input type="date" name="date_of_birth" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <select name="gender" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>
                <div class="form-group md:col-span-2">
                    <label>Alamat *</label>
                    <input type="text" name="address" required>
                </div>
                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text" name="subdistrict">
                </div>
                <div class="form-group">
                    <label>Kabupaten/Kota</label>
                    <input type="text" name="district">
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="active">Aktif</option>
                        <option value="recovered">Sembuh</option>
                        <option value="deceased">Meninggal</option>
                        <option value="treatment">Dalam Pengobatan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Diagnosis *</label>
                    <input type="date" name="diagnosis_date" required>
                </div>
                <div class="form-group md:col-span-2">
                    <label>Pilih Lokasi di Peta (Klik untuk memilih koordinat)</label>
                    <div id="map-picker" class="map-container"></div>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="number" step="0.000001" name="latitude" id="input-lat" readonly style="background: #f8fafc;">
                        </div>
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="number" step="0.000001" name="longitude" id="input-lng" readonly style="background: #f8fafc;">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 md:col-span-2">
                    <button type="button" onclick="document.getElementById('modal-create').style.display='none'" class="btn" style="background: #f1f5f9; color: #64748b;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Upload CSV -->
    <div id="modal-upload" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-upload mr-2"></i>Upload Data CSV
                </h3>
                <button onclick="document.getElementById('modal-upload').style.display='none'" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.case.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Pilih File CSV</label>
                    <input type="file" name="csv_file" accept=".csv" required>
                    <small class="text-gray-500 mt-2 block">
                        Format CSV: patient_name,date_of_birth,gender,address,status,diagnosis_date,subdistrict,district,latitude,longitude
                    </small>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold mb-2">Contoh Format CSV:</h4>
                    <pre class="text-sm text-gray-600">patient_name,date_of_birth,gender,address,status,diagnosis_date,subdistrict,district,latitude,longitude
John Doe,1990-01-15,male,Jl. Merdeka No. 123,active,2024-01-15,Lhokseumawe,Aceh Utara,5.1794,97.1414
Jane Smith,1985-05-20,female,Jl. Cut Nyak Dien No. 45,recovered,2024-01-20,Banda Aceh,Aceh Utara,5.2000,97.1000</pre>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('modal-upload').style.display='none'" class="btn" style="background: #f1f5f9; color: #64748b;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload mr-2"></i>Upload Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let map, marker;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map picker
            const mapEl = document.getElementById('map-picker');
            if (mapEl) {
                map = L.map('map-picker').setView([5.1794, 97.1414], 10);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Force map resize after a short delay
                setTimeout(() => {
                    map.invalidateSize();
                }, 100);

                // Click to select coordinates
                map.on('click', function(e) {
                    const lat = e.latlng.lat;
                    const lng = e.latlng.lng;
                    
                    // Update form inputs
                    document.getElementById('input-lat').value = lat.toFixed(6);
                    document.getElementById('input-lng').value = lng.toFixed(6);
                    
                    // Update marker
                    if (marker) map.removeLayer(marker);
                    marker = L.marker([lat, lng]).addTo(map)
                        .bindPopup(`Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`);
                });
            }
        });

        // Re-initialize map when modal opens
        document.addEventListener('click', function(e) {
            if (e.target.textContent === 'Tambah Data') {
                setTimeout(() => {
                    if (map) {
                        map.invalidateSize();
                    }
                }, 200);
            }
        });

        function editCase(id) {
            // TODO: Implement edit functionality
            alert('Fitur edit akan segera tersedia!');
        }
    </script>
</body>
</html>