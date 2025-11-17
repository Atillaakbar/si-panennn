<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
    }

    .report-preview-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        animation: fadeIn 0.7s ease-out;
    }
     @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .report-header {
        background: linear-gradient(135deg, #4a90e2 0%, #50e3c2 100%);
        color: #fff;
        padding: 1.5rem 2rem;
        border-radius: 16px 16px 0 0;
    }
    .report-header .title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }
    .report-header .subtitle {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
    }
    
    .action-bar {
        padding: 1rem 2rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    
    .table-preview thead th {
        background-color: #F8F9FC;
        font-weight: 600;
        color: #64748b;
    }
    .table-preview tbody tr:hover {
        background-color: #f1f5f9;
    }

    .summary-section {
        background-color: #F8F9FC;
        padding: 1.5rem 2rem;
        border-radius: 0 0 16px 16px;
    }
    .summary-item .label {
        color: #64748b;
        font-weight: 500;
    }
     .summary-item .value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
    }
</style>
<!-- Akhir: Custom CSS -->

<div class="container-fluid px-4">
    <div class="card report-preview-card my-4">
        <!-- Header Laporan -->
        <div class="report-header">
            <h2 class="title"><i class="fas fa-tractor me-2"></i><?= esc($judul); ?></h2>
            <p class="subtitle">Laporan data hasil panen untuk periode yang dipilih.</p>
        </div>
        
        <!-- Bar Aksi -->
        <div class="action-bar d-flex justify-content-between align-items-center">
            <div>
                <strong>Periode:</strong> <?= date('d M Y', strtotime($periode[0])); ?> s/d <?= date('d M Y', strtotime($periode[1])); ?>
            </div>
            <div>
                <a href="/laporan" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                <!-- Form tersembunyi untuk download -->
                <form action="/laporan/pdf" method="post" class="d-inline" target="_blank">
                    <?= csrf_field() ?>
                    <input type="hidden" name="jenis_laporan" value="panen">
                    <input type="hidden" name="tanggal_mulai" value="<?= esc($periode[0]); ?>">
                    <input type="hidden" name="tanggal_selesai" value="<?= esc($periode[1]); ?>">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf me-1"></i> PDF</button>
                </form>
                <form action="/laporan/excel" method="post" class="d-inline">
                     <?= csrf_field() ?>
                    <input type="hidden" name="jenis_laporan" value="panen">
                    <input type="hidden" name="tanggal_mulai" value="<?= esc($periode[0]); ?>">
                    <input type="hidden" name="tanggal_selesai" value="<?= esc($periode[1]); ?>">
                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-file-excel me-1"></i> Excel</button>
                </form>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-preview mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Tanggal Panen</th>
                            <th>Komoditas</th>
                            <th>Jumlah (Ton)</th>
                            <th>Lokasi</th>
                            <th>Pengguna</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporan)) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">Tidak ada data pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php 
                                $i = 1; 
                                $totalVolume = 0;
                                foreach ($laporan as $item) : 
                                $totalVolume += $item['jumlah'];
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i++; ?></td>
                                    <td><?= date('d M Y', strtotime($item['tanggal_panen'])); ?></td>
                                    <td><?= esc($item['komoditas']); ?></td>
                                    <td><?= number_format($item['jumlah'], 2, ',', '.'); ?></td>
                                    <td><?= esc($item['lokasi']); ?></td>
                                    <td><?= esc($item['nama_lengkap']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan Data -->
        <?php if (!empty($laporan)): ?>
        <div class="summary-section">
            <div class="row">
                <div class="col-md-4">
                    <div class="summary-item">
                        <div class="label">Total Volume Panen</div>
                        <div class="value"><?= number_format($totalVolume, 2, ',', '.'); ?> Ton</div>
                    </div>
                </div>
                <div class="col-md-4">
                     <div class="summary-item">
                        <div class="label">Jumlah Data</div>
                        <div class="value"><?= count($laporan); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>

