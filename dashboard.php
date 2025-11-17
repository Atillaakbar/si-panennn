<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Sertakan Chart.js dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Awal: Custom CSS untuk Dasbor Premium -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
        background-color: #F8F9FC;
    }

    /* Header Halaman */
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        padding-bottom: 1rem;
    }
    .welcome-text .title { font-size: 1.8rem; font-weight: 700; color: #2c3e50; }
    .welcome-text .subtitle { font-size: 1rem; color: #7f8c8d; margin-top: 0.25rem; }
    .header-date {
        background-color: #fff;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        color: #34495e;
        border: 1px solid #e3e6f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Kartu KPI */
    .kpi-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        background-color: #fff;
        display: flex;
        flex-direction: column;
    }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .kpi-card .card-body { 
        display: flex; 
        align-items: center; 
        gap: 1rem;
    }
    .kpi-icon {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #fff;
    }
    .kpi-icon.bg-success { background-color: #2ecc71; }
    .kpi-icon.bg-warning { background-color: #f1c40f; }
    .kpi-icon.bg-info { background-color: #3498db; }
    .kpi-icon.bg-danger { background-color: #e74c3c; }

    .kpi-content .value { font-size: 1.7rem; font-weight: 700; color: #2c3e50; }
    .kpi-content .title { font-size: 0.9rem; font-weight: 500; color: #7f8c8d; }

    /* Grafik & Kartu Lainnya */
    .main-chart-card, .side-card {
        border: none; border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        background-color: #fff;
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .card-header-custom {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e3e6f0;
        background-color: transparent;
    }
    .card-title-custom { font-weight: 600; color: #2c3e50; }
    
    /* Daftar Aktivitas */
    .activity-list .activity-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .activity-list .activity-item:last-child { border-bottom: none; }
    .activity-icon {
        width: 35px; height: 35px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; margin-right: 1rem;
    }
    .activity-content .text { font-weight: 500; color: #34495e; }
    .activity-content .time { font-size: 0.8rem; color: #95a5a6; }
</style>
<!-- Akhir: Custom CSS -->

<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="page-header mt-4 mb-4">
        <div class="welcome-text">
            <h1 class="title">Selamat Datang, <?= session()->get('nama_lengkap'); ?>!</h1>
            <p class="subtitle">Berikut adalah ringkasan aktivitas dan performa pertanian Anda.</p>
        </div>
        <div class="header-date">
            <i class="fas fa-calendar-alt"></i>
            <span><?= date('d F Y'); ?></span>
        </div>
    </div>

    <!-- Kartu KPI (Key Performance Indicators) -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="kpi-icon bg-success"><i class="fas fa-wallet"></i></div>
                    <div class="kpi-content">
                        <div class="value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
                        <div class="title">Total Pendapatan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="kpi-icon bg-warning"><i class="fas fa-weight-hanging"></i></div>
                    <div class="kpi-content">
                        <div class="value"><?= number_format($total_volume_panen, 2, ',', '.'); ?> Ton</div>
                        <div class="title">Total Volume Panen</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                <div class="card-body">
                    <div class="kpi-icon bg-info"><i class="fas fa-database"></i></div>
                    <div class="kpi-content">
                        <div class="value"><?= $total_data_panen; ?></div>
                        <div class="title">Total Data Panen</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="kpi-card">
                 <div class="card-body">
                    <div class="kpi-icon bg-danger"><i class="fas fa-leaf"></i></div>
                    <div class="kpi-content">
                        <div class="value"><?= $tanaman_aktif; ?></div>
                        <div class="title">Tanaman Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Utama: Grafik dan Aktivitas -->
    <div class="row">
        <!-- Kolom Kiri: Grafik Pendapatan -->
        <div class="col-lg-8 mb-4">
            <div class="card main-chart-card">
                <div class="card-header-custom">
                    <h6 class="card-title-custom">Grafik Pendapatan Bulanan (Rp)</h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Panen Terdekat & Aktivitas Terbaru -->
        <div class="col-lg-4 mb-4">
            <!-- Panen Terdekat -->
            <div class="card side-card mb-4">
                 <div class="card-header-custom">
                    <h6 class="card-title-custom">Jadwal Panen Terdekat</h6>
                </div>
                <div class="card-body">
                    <div class="activity-list">
                        <?php if (empty($jadwal_panen_terdekat)) : ?>
                            <p class="text-center text-muted">Tidak ada jadwal panen terdekat.</p>
                        <?php else: ?>
                            <?php foreach($jadwal_panen_terdekat as $jadwal): ?>
                            <div class="activity-item">
                                <div class="activity-icon bg-warning"><i class="fas fa-calendar-check"></i></div>
                                <div class="activity-content">
                                    <div class="text"><?= esc($jadwal['komoditas']); ?> (<?= esc($jadwal['lokasi']); ?>)</div>
                                    <div class="time"><?= date('d M Y', strtotime($jadwal['perkiraan_panen'])); ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Akses Cepat -->
            <div class="card side-card">
                <div class="card-header-custom">
                    <h6 class="card-title-custom">Akses Cepat</h6>
                </div>
                <div class="card-body">
                     <div class="d-grid gap-2">
                        <a href="/panen/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Input Data Panen</a>
                        <a href="/penjualan/create" class="btn btn-success"><i class="fas fa-dollar-sign me-2"></i> Catat Penjualan</a>
                        <a href="/tanaman/create" class="btn btn-warning"><i class="fas fa-seedling me-2"></i> Catat Tanam Baru</a>
                        <a href="/laporan" class="btn btn-info"><i class="fas fa-file-alt me-2"></i> Buat Laporan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- JavaScript untuk Grafik -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Data dari controller
    const chartLabels = <?= json_encode(array_keys($grafik_pendapatan)); ?>;
    const chartData = <?= json_encode(array_values($grafik_pendapatan)); ?>;

    // Gradien untuk area chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(52, 152, 219, 0.4)');
    gradient.addColorStop(1, 'rgba(52, 152, 219, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan',
                data: chartData,
                borderColor: '#3498db',
                backgroundColor: gradient,
                borderWidth: 3,
                tension: 0.4, // Membuat garis melengkung
                fill: true,
                pointBackgroundColor: '#3498db',
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>

<?= $this->endSection(); ?>
