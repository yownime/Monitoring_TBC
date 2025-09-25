# Dashboard TBC Paru - Aceh Utara

Dashboard interaktif untuk monitoring dan analisis kasus Tuberculosis (TBC) Paru di wilayah Aceh Utara.

## Fitur

### 🗺️ Peta Interaktif
- Peta interaktif menggunakan Leaflet.js
- Marker dengan ukuran berdasarkan jumlah kasus
- Popup informasi detail untuk setiap lokasi
- Zoom controls yang responsif

### 📊 Statistik Ringkas
- Total kasus TBC
- Kasus aktif
- Jumlah sembuh
- Jumlah meninggal
- Tampilan dengan gradient cards yang menarik

### 📈 Tren Kasus Bulanan
- Chart interaktif menggunakan Chart.js
- Data tren 12 bulan terakhir
- Tooltip informatif
- Responsive design

### 🔮 Prediksi Akumulasi
- Multiple model prediksi (Linear Regression, Polynomial, Exponential)
- Input periode prediksi (1-12 bulan)
- Visualisasi hasil prediksi pada chart
- Notifikasi hasil prediksi

### 🎯 Klasterisasi Kecamatan
- Multiple metode clustering (KMeans, Hierarchical, DBSCAN)
- Visualisasi cluster pada peta
- Warna berbeda untuk setiap cluster
- Feedback visual saat proses

## Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Frontend**: HTML5, CSS3, JavaScript
- **Styling**: Tailwind CSS
- **Maps**: Leaflet.js
- **Charts**: Chart.js
- **Icons**: Emoji icons

## Instalasi

1. Clone repository ini
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Build assets:
   ```bash
   npm run build
   ```

5. Jalankan server:
   ```bash
   php artisan serve
   ```

6. Akses dashboard di: `http://localhost:8000/dashboard`

## Struktur Project

```
├── app/
│   └── Http/Controllers/
│       └── DashboardController.php
├── resources/
│   └── views/
│       └── dashboard/
│           └── index.blade.php
├── routes/
│   └── web.php
└── public/
```

## Fitur Interaktif

### Peta
- Klik marker untuk melihat detail kasus
- Zoom in/out untuk navigasi
- Marker berubah warna berdasarkan jumlah kasus

### Chart
- Hover untuk melihat nilai detail
- Responsive terhadap ukuran layar
- Update otomatis saat prediksi

### Kontrol
- Dropdown untuk memilih model/metode
- Input number dengan kontrol up/down
- Button dengan loading state

## Demo Data

Dashboard menggunakan data sample untuk demonstrasi:
- 11 lokasi di wilayah Aceh Utara dan sekitarnya
- Data kasus TBC per lokasi
- Tren bulanan 12 bulan terakhir
- Simulasi clustering dan prediksi

## Pengembangan

Untuk pengembangan lebih lanjut, pertimbangkan:
- Integrasi dengan database real
- API endpoints untuk data dinamis
- Authentication dan authorization
- Export data ke PDF/Excel
- Real-time updates
- Mobile responsive improvements

## Lisensi

Project ini dibuat untuk keperluan demonstrasi dan pembelajaran.