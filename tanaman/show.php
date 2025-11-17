<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS untuk Halaman Detail -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
        background-color: #F8F9FC;
    }

    .btn-back {
        background-color: #fff;
        border: 1px solid #e3e6f0;
        color: #5a5c69;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    .btn-back:hover {
        background-color: #f8f9fa;
        color: #3a3b45;
    }

    /* Kartu Utama */
    .main-card {
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        border-radius: 12px;
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

    .card-header-custom {
        border-bottom: 1px solid #f0f0f0;
    }

    .card-title-custom {
        font-weight: 700;
        color: #2c3e50;
    }

    /* Kartu Detail Tanaman (Sidebar Kanan) */
    .detail-card {
        border-radius: 10px;
        border: 1px solid #e3e6f0;
        background-color: #fff;
    }
    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fa;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: 500;
        color: #7f8c8d;
    }
    .detail-value {
        font-weight: 600;
        color: #2c3e50;
    }
    .badge-komoditas {
        padding: 0.4em 0.8em; border-radius: 8px; font-weight: 600; font-size: 0.9rem;
        background-color: #eaf5ff; color: #3498db;
    }
    
    /* Tombol Tambah Catatan */
    .btn-add-progress {
        background: linear-gradient(45deg, #2ecc71, #28b463);
        border: none;
        border-radius: 20px;
        color: #fff;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        transition: all 0.3s ease;
    }
    .btn-add-progress:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(46, 204, 113, 0.5);
    }
</style>
<!-- Akhir: Custom CSS -->

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <a href="/tanaman" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Daftar Tanaman
        </a>
    </div>

    <div class="row">
        <!-- Kolom Kiri: Grafik -->
        <div class="col-lg-8 mb-4">
            <div class="card main-card">
                <div class="card-header bg-white card-header-custom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 card-title-custom">Grafik Perkembangan Tinggi Tanaman</h5>
                    <a href="/tanaman/add_progress/<?= $tanaman['id']; ?>" class="btn btn-add-progress">
                        <i class="fas fa-plus me-2"></i>Tambah Catatan Mingguan
                    </a>
                </div>
                <div class="card-body p-4">
                    <canvas id="growthChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail & Riwayat -->
        <div class="col-lg-4 mb-4">
            <!-- Kartu Detail -->
            <div class="card main-card mb-4">
                <div class="card-header bg-white card-header-custom">
                    <h6 class="mb-0 card-title-custom">Detail Tanaman</h6>
                </div>
                <div class="card-body p-4">
                    <div class="detail-item">
                        <span class="detail-label">Komoditas</span>
                        <span class="badge-komoditas"><?= esc(ucfirst($tanaman['komoditas'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Lokasi</span>
                        <span class="detail-value"><?= esc($tanaman['lokasi']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Tanam</span>
                        <span class="detail-value"><?= date('d M Y', strtotime($tanaman['tanggal_tanam'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Perkiraan Panen</span>
                        <span class="detail-value"><?= date('d M Y', strtotime($tanaman['perkiraan_panen'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Kartu Riwayat Catatan -->
            <div class="card main-card">
                 <div class="card-header bg-white card-header-custom">
                    <h6 class="mb-0 card-title-custom">Riwayat Catatan</h6>
                </div>
                <div class="card-body p-2" style="max-height: 250px; overflow-y: auto;">
                    <table class="table table-borderless table-sm">
                        <tbody>
                            <?php if (!empty($perkembangan)) : ?>
                                <?php foreach (array_reverse($perkembangan) as $progres) : ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold">Minggu ke-<?= esc($progres['minggu_ke']); ?></div>
                                            <div class="small text-muted"><?= date('d M Y', strtotime($progres['tanggal_catatan'])); ?></div>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="fw-bolder"><?= esc($progres['tinggi_tanaman_cm']); ?> cm</div>
                                            <div class="small text-muted"><?= esc(ucfirst($progres['kondisi'])); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td class="text-center text-muted p-3">Belum ada catatan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Script untuk Inisialisasi Grafik -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('growthChart').getContext('2d');

        // Membuat Gradien
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(46, 204, 113, 0.4)');
        gradient.addColorStop(1, 'rgba(46, 204, 113, 0)');

        const growthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= $chartLabels; ?>, // Data dari controller
                datasets: [{
                    label: 'Tinggi Tanaman (cm)',
                    data: <?= $chartTinggi; ?>, // Data dari controller
                    
                    // Styling Garis
                    borderColor: '#2ecc71',
                    borderWidth: 3,
                    
                    // Styling Area di Bawah Garis
                    backgroundColor: gradient,
                    fill: true,

                    // Styling Titik Data
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2ecc71',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,

                    // Membuat garis melengkung
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0',
                            borderDash: [5, 5]
                        },
                        ticks: {
                            callback: function(value) {
                                return value + ' cm'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Sembunyikan legend bawaan
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: '#2c3e50',
                        titleFont: { weight: 'bold' },
                        bodyFont: { size: 14 },
                        padding: 12,
                        cornerRadius: 8,
                        boxPadding: 4,
                        callbacks: {
                            label: function(context) {
                                return ` Tinggi: ${context.parsed.y} cm`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>

<?= $this->endSection(); ?>
