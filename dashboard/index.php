<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Sertakan Chart.js dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Awal: Custom CSS untuk Dasbor Premium -->
<style>
    /* PERUBAHAN: Mengimpor font Poppins */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
    
    body {
        /* PERUBAHAN: Menggunakan font Poppins */
        font-family: 'Poppins', sans-serif;
        background-color: #F8F9FC;
    }

    /* Header Halaman Utama */
    .main-header {
        background: linear-gradient(135deg, #4a90e2 0%, #50e3c2 100%);
        padding: 2rem;
        border-radius: 16px;
        color: #fff;
        margin-bottom: 2rem;
        animation: slideDown 0.7s ease-out;
    }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

    /* PERBAIKAN FONT: Judul Utama */
    .main-header .title { 
        font-size: 2.2rem; /* Sedikit lebih besar */
        font-weight: 800; 
        margin: 0;
        text-shadow: 0px 2px 4px rgba(0,0,0,0.2); /* Efek bayangan */
        letter-spacing: -0.5px; /* Spasi antar huruf */
    }
    /* PERBAIKAN FONT: Subjudul */
    .main-header .subtitle { 
        font-size: 1rem; 
        opacity: 0.9; 
        margin: 0.25rem 0 1.5rem 0;
        text-shadow: 0px 1px 3px rgba(0,0,0,0.15); /* Efek bayangan halus */
    }
    
    /* Tombol Akses Cepat di Header */
    .quick-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
    .btn-quick-action {
        background-color: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        font-weight: 600;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-quick-action:hover { background-color: rgba(255,255,255,0.3); color: #fff; transform: translateY(-2px); }

    /* Kartu KPI */
    .kpi-card {
        border: none; border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
        transition: all 0.3s ease;
        background-color: #fff;
        overflow: hidden;
    }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
    .kpi-card .card-body { padding: 1.5rem; position: relative; }
    .kpi-card .value { font-size: 1.8rem; font-weight: 700; color: #1e293b; }
    .kpi-card .title { font-size: 0.9rem; font-weight: 500; color: #64748b; }
    .kpi-card .icon {
        position: absolute; right: -15px; bottom: -15px;
        font-size: 5rem;
        opacity: 0.08;
        color: #000;
    }
    
    /* Kartu Grafik & Tabel */
    .data-card {
        border: none; border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
        background-color: #fff;
        animation: fadeIn 0.8s ease-out;
    }
    .card-header-custom {
        padding: 1.25rem; border-bottom: 1px solid #f0f0f0; background-color: transparent;
    }
    .card-title-custom { font-weight: 700; color: #2c3e50; font-size: 1.1rem; }
    
    /* Tabel Aktivitas */
    .table-activity { font-size: 0.9rem; }
    .table-activity thead th { background-color: #F8F9FC; border: none; font-weight: 600; }
    .table-activity tbody td { vertical-align: middle; border-color: #f0f0f0; }
    .badge-komoditas { padding: 0.4em 0.8em; border-radius: 20px; font-weight: 500; }
</style>
<!-- Akhir: Custom CSS -->

<div class="container-fluid px-4">
    <!-- Header Halaman Utama dengan Akses Cepat -->
    <div class="main-header mt-4">
        <div>
            <h1 class="title">Dasbor Utama</h1>
            <p class="subtitle">Selamat datang kembali, <?= session()->get('nama_lengkap'); ?>!</p>
            <div class="quick-actions">
                <a href="/panen/create" class="btn btn-quick-action"><i class="fas fa-plus me-2"></i> Input Panen</a>
                <a href="/penjualan/create" class="btn btn-quick-action"><i class="fas fa-dollar-sign me-2"></i> Catat Penjualan</a>
                <a href="/tanaman/create" class="btn btn-quick-action"><i class="fas fa-seedling me-2"></i> Catat Tanaman</a>
                <a href="/laporan" class="btn btn-quick-action"><i class="fas fa-file-alt me-2"></i> Buat Laporan</a>
            </div>
        </div>
    </div>

    <!-- Kartu KPI (Key Performance Indicators) -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
                    <div class="title">Total Pendapatan</div>
                    <i class="fas fa-wallet icon"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="value"><?= number_format($total_volume_panen, 2, ',', '.'); ?> Ton</div>
                    <div class="title">Total Volume Panen</div>
                    <i class="fas fa-weight-hanging icon"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="value"><?= $total_data_panen; ?></div>
                    <div class="title">Total Data Panen</div>
                    <i class="fas fa-database icon"></i>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                 <div class="card-body">
                    <div class="value"><?= $tanaman_aktif; ?></div>
                    <div class="title">Tanaman Aktif</div>
                    <i class="fas fa-leaf icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Utama: Grafik dan Aktivitas Samping -->
    <div class="row">
        <!-- Kolom Kiri: Grafik Pendapatan -->
        <div class="col-lg-8 mb-4">
            <div class="data-card h-100">
                <div class="card-header-custom">
                    <h6 class="card-title-custom">Grafik Pendapatan Bulanan</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="height: 350px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Komposisi Komoditas & Aktivitas -->
        <div class="col-lg-4 mb-4">
             <div class="data-card h-100">
                 <div class="card-header-custom">
                    <h6 class="card-title-custom">Komposisi Komoditas Panen</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="komoditasChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
    </div>
    
</div>


<!-- JavaScript untuk Grafik -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. GRAFIK PENDAPATAN (LINE CHART)
    const revenueCtx = document.getElementById('revenueChart')?.getContext('2d');
    if (revenueCtx) {
        const revenueLabels = <?= json_encode(array_keys($grafik_pendapatan)); ?>;
        const revenueData = <?= json_encode(array_values($grafik_pendapatan)); ?>;
        const gradient = revenueCtx.createLinearGradient(0, 0, 0, 350);
        gradient.addColorStop(0, 'rgba(74, 144, 226, 0.4)');
        gradient.addColorStop(1, 'rgba(74, 144, 226, 0)');

        new Chart(revenueCtx, {
            type: 'line', data: { labels: revenueLabels, datasets: [{
                label: 'Pendapatan', data: revenueData, borderColor: '#4A90E2',
                backgroundColor: gradient, borderWidth: 3, tension: 0.4, fill: true,
                pointBackgroundColor: '#fff', pointBorderColor: '#4A90E2', pointBorderWidth: 2,
                pointRadius: 5, pointHoverRadius: 7,
            }]},
            options: { responsive: true, maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + v.toLocaleString('id-ID') }}},
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => `Rp ${c.parsed.y.toLocaleString('id-ID')}` }}}
            }
        });
    }

    // 2. GRAFIK KOMODITAS (DONUT CHART)
    const komoditasCtx = document.getElementById('komoditasChart')?.getContext('2d');
    if (komoditasCtx) {
        const komoditasLabels = <?= json_encode(array_keys($komposisi_komoditas)); ?>;
        const komoditasData = <?= json_encode(array_values($komposisi_komoditas)); ?>;
        
        new Chart(komoditasCtx, {
            type: 'doughnut', data: { labels: komoditasLabels, datasets: [{
                label: 'Jumlah Panen', data: komoditasData,
                backgroundColor: ['#4A90E2', '#50E3C2', '#F5A623', '#BD10E0', '#7ED321', '#9013FE'],
                borderColor: '#fff',
                borderWidth: 4,
                hoverOffset: 8
            }]},
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%',
                plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, pointStyle: 'circle' } }}
            }
        });
    }
});
</script>

<?= $this->endSection(); ?>

