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
    <!-- Navigation - Blue medical theme -->
    <header style="background: linear-gradient(135deg,#1e40af 0%, #3b82f6 50%, #60a5fa 100%); box-shadow: 0 2px 12px rgba(30,64,175,.25);">
        <div class="header-content" style="max-width: 1200px; margin: 0 auto; display:flex; align-items:center; justify-content:space-between; padding: 0.75rem 1rem; color:#fff;">
            <a href="/" class="logo" style="display:flex; align-items:center; gap:.5rem; font-weight:800; letter-spacing:.3px; color:#fff; text-decoration:none;">
                <span style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; border-radius:10px; background: rgba(255,255,255,.2); border:1px solid rgba(255,255,255,.35);">
                    <!-- lung icon -->
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="color:#fff">
                        <path d="M12 2C8.5 2 6 4.5 6 8c0 2.5 1.5 4.5 3 6l3 3 3-3c1.5-1.5 3-3.5 3-6 0-3.5-2.5-6-6-6z" fill="currentColor"/>
                        <path d="M9 8h6M12 5v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>TBC Health Monitor • Admin</span>
            </a>
            <div class="nav-links" style="display:flex; align-items:center; gap:.5rem;">
                <a href="/dashboard" style="color:#fff; text-decoration:none; padding:.4rem .6rem; border-radius:8px; background: rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left:.5rem;">
                    @csrf
                    <button type="submit" class="btn" style="background:#ef4444; color:#fff; padding: 0.5rem 0.75rem; border-radius: 8px; border:none;">
                        <i class="fas fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Sidebar - Blue theme -->
    <nav class="sidebar" style="background: linear-gradient(180deg, #0b2e66 0%, #123a8b 60%, #0a4fa9 100%); color:#f1f5f9; margin:0; top:0; height:100vh;">
        <div class="sidebar-content" style="padding:88px 0 0 0; margin:0;">
            <div class="menu-group" style="margin:0 0 1.5rem 0;">
                <h3 style="font-size:.85rem; text-transform:uppercase; letter-spacing:.08em; color:#cbd5e1; margin:0; padding:1rem 1rem 0.5rem 1rem;">Menu Utama</h3>
                <a href="/admin/management" class="menu-item active" style="display:flex; align-items:center; gap:.6rem; padding:.75rem 1rem; border-radius:0; color:#ffffff; text-decoration:none; background: rgba(255,255,255,.18); border-top:1px solid rgba(255,255,255,.25); border-bottom:1px solid rgba(255,255,255,.18);">
                    <i class="fas fa-database"></i>
                    Manajemen Data
                </a>
            </div>
            <div class="menu-group" style="margin:0;">
                <h3 style="font-size:.85rem; text-transform:uppercase; letter-spacing:.08em; color:#cbd5e1; margin:0; padding:1rem 1rem 0.5rem 1rem;">Navigasi</h3>
                <a href="/dashboard" class="menu-item" style="display:flex; align-items:center; gap:.6rem; padding:.75rem 1rem; border-radius:0; color:#f8fafc; text-decoration:none; background: rgba(255,255,255,.08); border-top:1px solid rgba(255,255,255,.18); border-bottom:1px solid rgba(255,255,255,.12);">
                    <i class="fas fa-chart-line"></i>
                    Dashboard Utama
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content" style="margin-top:0; padding-top:96px;">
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
                <div class="pagination" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding-top:0.5rem;">
                    <div class="text-gray-700" style="color:#334155; font-size:14px;">
                        Menampilkan <strong>{{ $cases->firstItem() }}</strong>–<strong>{{ $cases->lastItem() }}</strong> dari <strong>{{ $cases->total() }}</strong> data
                    </div>
                    <nav aria-label="Pagination" style="margin-left:auto;">
                        <ul style="display:flex; list-style:none; gap:8px; margin:0; padding:0;">
                            {{-- Previous Page Link --}}
                            @if ($cases->onFirstPage())
                                <li style="opacity:.4;">
                                    <span class="btn" style="background:#f1f5f9; color:#64748b; padding:6px 10px; border-radius:8px; cursor:not-allowed;">&laquo;</span>
                                </li>
                            @else
                                <li>
                                    <a class="btn" href="{{ $cases->previousPageUrl() }}" rel="prev" style="background:#eff6ff; color:#1e40af; padding:6px 10px; border-radius:8px; text-decoration:none;">&laquo;</a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @for ($page = 1; $page <= $cases->lastPage(); $page++)
                                @if ($page == $cases->currentPage())
                                    <li>
                                        <span class="btn" aria-current="page" style="background:#1e40af; color:#fff; padding:6px 12px; border-radius:8px;">{{ $page }}</span>
                                    </li>
                                @else
                                    <li>
                                        <a class="btn" href="{{ $cases->url($page) }}" style="background:#f8fafc; color:#334155; padding:6px 12px; border-radius:8px; text-decoration:none;">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            {{-- Next Page Link --}}
                            @if ($cases->hasMorePages())
                                <li>
                                    <a class="btn" href="{{ $cases->nextPageUrl() }}" rel="next" style="background:#eff6ff; color:#1e40af; padding:6px 10px; border-radius:8px; text-decoration:none;">&raquo;</a>
                                </li>
                            @else
                                <li style="opacity:.4;">
                                    <span class="btn" style="background:#f1f5f9; color:#64748b; padding:6px 10px; border-radius:8px; cursor:not-allowed;">&raquo;</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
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
                    <label>Alamat</label>
                    <input type="text" name="address" placeholder="Alamat">
                </div>
                <div class="form-group">
                    <label>Kecamatan *</label>
                    <select name="subdistrict" id="select-subdistrict" required>
                        <option value="">Pilih Kecamatan</option>
                        <option value="Baktiya">Baktiya</option>
                        <option value="Baktiya Barat">Baktiya Barat</option>
                        <option value="Banda Baro">Banda Baro</option>
                        <option value="Cot Girek">Cot Girek</option>
                        <option value="Dewantara">Dewantara</option>
                        <option value="Geureudong Pase">Geureudong Pase</option>
                        <option value="Kuta Makmur">Kuta Makmur</option>
                        <option value="Langkahan">Langkahan</option>
                        <option value="Lapang">Lapang</option>
                        <option value="Lhoksukon">Lhoksukon</option>
                        <option value="Matangkuli">Matangkuli</option>
                        <option value="Meurah Mulia">Meurah Mulia</option>
                        <option value="Muara Batu">Muara Batu</option>
                        <option value="Nisam">Nisam</option>
                        <option value="Nisam Antara">Nisam Antara</option>
                        <option value="Paya Bakong">Paya Bakong</option>
                        <option value="Pirak Timur">Pirak Timur</option>
                        <option value="Samudera">Samudera</option>
                        <option value="Sawang">Sawang</option>
                        <option value="Seunuddon">Seunuddon</option>
                        <option value="Simpang Keuramat">Simpang Keuramat</option>
                        <option value="Syamtalira Aron">Syamtalira Aron</option>
                        <option value="Syamtalira Bayu">Syamtalira Bayu</option>
                        <option value="Tanah Jambo Aye">Tanah Jambo Aye</option>
                        <option value="Tanah Luas">Tanah Luas</option>
                        <option value="Tanah Pasir">Tanah Pasir</option>
                        <option value="Baktiya Barat">Baktiya Barat</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kabupaten/Kota</label>
                    <input type="text" name="district" value="Aceh Utara" readonly>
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
                <div class="form-group md:col-span-2" style="display:none;">
                    <label>Pilih Lokasi di Peta</label>
                    <div id="map-picker" class="map-container"></div>
                    <input type="hidden" name="latitude" id="input-lat">
                    <input type="hidden" name="longitude" id="input-lng">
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

    <!-- Modal Edit -->
    <div id="modal-edit" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-edit mr-2"></i>Edit Kasus
                </h3>
                <button onclick="document.getElementById('modal-edit').style.display='none'" class="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-patient-name">Nama Pasien *</label>
                        <input type="text" id="edit-patient-name" name="patient_name" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-patient-id">ID Pasien</label>
                        <input type="text" id="edit-patient-id" name="patient_id" placeholder="Auto-generate jika kosong">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-date-of-birth">Tanggal Lahir *</label>
                        <input type="date" id="edit-date-of-birth" name="date_of_birth" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-gender">Jenis Kelamin *</label>
                        <select id="edit-gender" name="gender" required>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit-address">Alamat *</label>
                    <textarea id="edit-address" name="address" rows="2" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-status">Status *</label>
                        <select id="edit-status" name="status" required>
                            <option value="active">Aktif</option>
                            <option value="recovered">Sembuh</option>
                            <option value="deceased">Meninggal</option>
                            <option value="treatment">Dalam Perawatan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit-diagnosis-date">Tanggal Diagnosis *</label>
                        <input type="date" id="edit-diagnosis-date" name="diagnosis_date" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-subdistrict">Kecamatan</label>
                        <select id="edit-subdistrict" name="subdistrict">
                            <option value="">Pilih Kecamatan</option>
                            <option value="Baktiya">Baktiya</option>
                            <option value="Baktiya Barat">Baktiya Barat</option>
                            <option value="Banda Baro">Banda Baro</option>
                            <option value="Cot Girek">Cot Girek</option>
                            <option value="Dewantara">Dewantara</option>
                            <option value="Geureudong Pase">Geureudong Pase</option>
                            <option value="Kuta Makmur">Kuta Makmur</option>
                            <option value="Langkahan">Langkahan</option>
                            <option value="Lapang">Lapang</option>
                            <option value="Lhoksukon">Lhoksukon</option>
                            <option value="Matangkuli">Matangkuli</option>
                            <option value="Meurah Mulia">Meurah Mulia</option>
                            <option value="Muara Batu">Muara Batu</option>
                            <option value="Nibong">Nibong</option>
                            <option value="Nisam">Nisam</option>
                            <option value="Nisam Antara">Nisam Antara</option>
                            <option value="Paya Bakong">Paya Bakong</option>
                            <option value="Pirak Timu">Pirak Timu</option>
                            <option value="Samudera">Samudera</option>
                            <option value="Sawang">Sawang</option>
                            <option value="Seunuddon">Seunuddon</option>
                            <option value="Simpang Kramat">Simpang Kramat</option>
                            <option value="Syamtalira Aron">Syamtalira Aron</option>
                            <option value="Syamtalira Bayu">Syamtalira Bayu</option>
                            <option value="Tanah Jambo Aye">Tanah Jambo Aye</option>
                            <option value="Tanah Luas">Tanah Luas</option>
                            <option value="Tanah Pasir">Tanah Pasir</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit-district">Kabupaten/Kota</label>
                        <input type="text" id="edit-district" name="district" value="Aceh Utara">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-latitude">Latitude</label>
                        <input type="number" id="edit-latitude" name="latitude" step="any" placeholder="5.1794">
                    </div>
                    <div class="form-group">
                        <label for="edit-longitude">Longitude</label>
                        <input type="number" id="edit-longitude" name="longitude" step="any" placeholder="97.1414">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit-symptoms">Gejala</label>
                    <textarea id="edit-symptoms" name="symptoms" rows="2" placeholder="Batuk, demam, dll"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit-treatment-notes">Catatan Perawatan</label>
                    <textarea id="edit-treatment-notes" name="treatment_notes" rows="2" placeholder="Catatan perawatan pasien"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit-doctor-name">Nama Dokter</label>
                        <input type="text" id="edit-doctor-name" name="doctor_name" placeholder="Nama dokter yang menangani">
                    </div>
                    <div class="form-group">
                        <label for="edit-hospital-name">Nama Rumah Sakit</label>
                        <input type="text" id="edit-hospital-name" name="hospital_name" placeholder="Nama rumah sakit">
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('modal-edit').style.display='none'" class="btn" style="background: #f1f5f9; color: #64748b;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let map, marker;
        const kecamatanCenter = {
            "Baktiya": [5.0799, 97.2674],
            "Baktiya Barat": [5.0975, 97.1950],
            "Banda Baro": [5.0403, 97.1966],
            "Cot Girek": [4.9876, 97.2655],
            "Dewantara": [5.2190, 97.0611],
            "Geureudong Pase": [4.9200, 97.1700],
            "Kuta Makmur": [5.0805, 97.0255],
            "Langkahan": [5.1707, 97.3393],
            "Lapang": [5.1810, 97.1790],
            "Lhoksukon": [5.0397, 97.2966],
            "Matangkuli": [5.0307, 97.1539],
            "Meurah Mulia": [5.0208, 97.1230],
            "Muara Batu": [5.2370, 97.0422],
            "Nisam": [5.0639, 97.0751],
            "Nisam Antara": [5.0215, 97.0540],
            "Paya Bakong": [4.9447, 97.1534],
            "Pirak Timur": [5.0741, 97.2085],
            "Samudera": [5.0686, 97.1832],
            "Sawang": [5.0855, 96.9700],
            "Seunuddon": [5.1796, 97.3352],
            "Simpang Keuramat": [5.0182, 97.0910],
            "Syamtalira Aron": [5.0843, 97.2228],
            "Syamtalira Bayu": [5.0090, 97.1894],
            "Tanah Jambo Aye": [5.1360, 97.3260],
            "Tanah Luas": [5.0616, 97.2476],
            "Tanah Pasir": [5.1150, 97.3010]
        };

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

            // Auto set position when kecamatan selected
            const select = document.getElementById('select-subdistrict');
            if (select) {
                select.addEventListener('change', function() {
                    const name = this.value;
                    const center = kecamatanCenter[name];
                    if (center && map) {
                        const [lat, lng] = center;
                        map.setView(center, 12);
                        if (marker) map.removeLayer(marker);
                        marker = L.marker(center).addTo(map)
                            .bindPopup(`${name}`);
                        document.getElementById('input-lat').value = lat.toFixed(6);
                        document.getElementById('input-lng').value = lng.toFixed(6);
                    }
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

        async function editCase(id) {
            try {
                // Show loading state
                const editButton = event.target;
                const originalText = editButton.innerHTML;
                editButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                editButton.disabled = true;
                
                // Fetch case data
                const response = await fetch(`/admin/management/case/${id}/edit`);
                if (!response.ok) {
                    throw new Error('Failed to fetch case data');
                }
                
                const caseData = await response.json();
                
                // Populate form with case data
                document.getElementById('edit-patient-name').value = caseData.patient_name || '';
                document.getElementById('edit-patient-id').value = caseData.patient_id || '';
                document.getElementById('edit-date-of-birth').value = caseData.date_of_birth || '';
                document.getElementById('edit-gender').value = caseData.gender || 'male';
                document.getElementById('edit-address').value = caseData.address || '';
                document.getElementById('edit-status').value = caseData.status || 'active';
                document.getElementById('edit-diagnosis-date').value = caseData.diagnosis_date || '';
                document.getElementById('edit-subdistrict').value = caseData.subdistrict || '';
                document.getElementById('edit-district').value = caseData.district || 'Aceh Utara';
                document.getElementById('edit-latitude').value = caseData.latitude || '';
                document.getElementById('edit-longitude').value = caseData.longitude || '';
                document.getElementById('edit-symptoms').value = caseData.symptoms || '';
                document.getElementById('edit-treatment-notes').value = caseData.treatment_notes || '';
                document.getElementById('edit-doctor-name').value = caseData.doctor_name || '';
                document.getElementById('edit-hospital-name').value = caseData.hospital_name || '';
                
                // Set form action
                document.getElementById('edit-form').action = `/admin/management/case/${id}`;
                
                // Show modal
                document.getElementById('modal-edit').style.display = 'flex';
                
                // Setup kecamatan change handler for edit modal
                const editSubdistrictSelect = document.getElementById('edit-subdistrict');
                editSubdistrictSelect.addEventListener('change', function() {
                    const name = this.value;
                    const center = kecamatanCenter[name];
                    if (center) {
                        const [lat, lng] = center;
                        document.getElementById('edit-latitude').value = lat.toFixed(6);
                        document.getElementById('edit-longitude').value = lng.toFixed(6);
                    }
                });
                
                // Reset button
                editButton.innerHTML = originalText;
                editButton.disabled = false;
                
            } catch (error) {
                console.error('Error loading case data:', error);
                alert('Gagal memuat data kasus. Silakan coba lagi.');
                
                // Reset button
                const editButton = event.target;
                editButton.innerHTML = '<i class="fas fa-edit"></i>';
                editButton.disabled = false;
            }
        }
    </script>
</body>
</html>