<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS Lanjutan -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
        background-color: #F8F9FC;
    }

    /* Header Halaman */
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        padding-bottom: 1rem; border-bottom: 1px solid #e3e6f0;
    }
    .page-title { font-size: 1.75rem; font-weight: 700; color: #2c3e50; }
    .page-subtitle { font-size: 0.9rem; color: #7f8c8d; margin-top: 0.25rem; }

    /* Kartu Statistik */
    .stat-card {
        border: none; border-left: 4px solid #3498db; border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06); transition: all 0.3s ease; background-color: #fff;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .stat-card .card-body { display: flex; justify-content: space-between; align-items: center; }
    .stat-card-title { font-size: 0.9rem; font-weight: 600; color: #3498db; text-transform: uppercase; margin-bottom: 5px;}
    .stat-card-value { font-size: 1.8rem; font-weight: 700; color: #2c3e50; }
    .stat-card-icon { font-size: 2.5rem; color: #e3e6f0; }
    .stat-card.border-success { border-left-color: #2ecc71; }
    .stat-card.border-success .stat-card-title { color: #2ecc71; }
    .stat-card.border-warning { border-left-color: #f1c40f; }
    .stat-card.border-warning .stat-card-title { color: #f1c40f; }
    
    /* Tabel Utama */
    .main-card {
        border: none; border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    
    .table-controls { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding: 1.25rem;}
    .search-form .form-control { border-radius: 20px; padding-left: 2.5rem; }
    .search-form .fa-search { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #bdc3c7; }

    .table thead th { background-color: #F8F9FC; border: none; color: #7f8c8d; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; padding-top: 1rem; padding-bottom: 1rem;}
    .table tbody tr { border-bottom: 1px solid #f0f0f0; }
    .table tbody tr:last-child { border-bottom: none; }
    .table tbody td { border: none; vertical-align: middle; padding: 1rem 1.25rem; }

    /* Elemen Kustom di Tabel */
    .user-info { display: flex; align-items: center; }
    .user-avatar { width: 40px; height: 40px; border-radius: 50%; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 12px; }
    .badge-komoditas { padding: 0.4em 0.8em; border-radius: 20px; font-weight: 500; font-size: 0.8rem; }
    .btn-aksi-container { display: flex; gap: 0.5rem; justify-content: flex-end; }
    .btn-aksi { padding: 0.5rem 1rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; transition: all 0.2s ease; border: none; }
    .btn-aksi-info { background-color: #eaf5ff; color: #3498db; }
    .btn-aksi-warning { background-color: #fff8e7; color: #f39c12; }
    .btn-aksi-danger { background-color: #ffeaef; color: #e74c3c; }
    .btn-aksi:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .currency { text-align: right; font-family: 'Courier New', Courier, monospace; font-weight: 600; }

    /* Gaya untuk Modal Detail */
    .modal-header { border-bottom: none; }
    .modal-title { font-weight: 700; color: #2c3e50; }
    .detail-item { margin-bottom: 1rem; }
    .detail-label { font-size: 0.85rem; font-weight: 600; color: #7f8c8d; display: block; margin-bottom: 0.25rem; }
    .detail-value { font-size: 1rem; font-weight: 500; color: #2c3e50; }
    .detail-note { background-color: #f8f9fa; border-left: 3px solid #3498db; padding: 1rem; border-radius: 8px; font-style: italic; color: #555; }
</style>
<!-- Akhir: Custom CSS Lanjutan -->

<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="page-header mt-4 mb-4">
        <div>
            <h1 class="page-title">Monitoring Penjualan</h1>
            <p class="page-subtitle">Analisis dan kelola semua data transaksi penjualan produk.</p>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <?php
        $totalPendapatan = array_sum(array_column($penjualan_data, 'total_pendapatan'));
        $totalTerjual = array_sum(array_column($penjualan_data, 'stok_terjual'));
        $komoditasTerlaris = 'N/A';
        if (!empty($penjualan_data)) {
            $komoditasCounts = array_count_values(array_column($penjualan_data, 'komoditas'));
            arsort($komoditasCounts);
            $komoditasTerlaris = array_key_first($komoditasCounts);
        }
    ?>
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-success">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Total Pendapatan</div>
                        <div class="stat-card-value">Rp <?= number_format($totalPendapatan, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-warning">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Produk Terlaris</div>
                        <div class="stat-card-value"><?= $komoditasTerlaris; ?></div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-trophy"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-info">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Total Stok Terjual</div>
                        <div class="stat-card-value"><?= number_format($totalTerjual, 2, ',', '.'); ?> Kg</div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-boxes"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Utama -->
    <div class="card main-card mb-4">
        <div class="table-controls">
             <div class="search-form position-relative">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari penjualan...">
            </div>
            <a href="/penjualan/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Catat Penjualan Baru</a>
        </div>

        <div class="table-responsive">
            <table id="penjualanTable" class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Penjual</th>
                        <th>Komoditas</th>
                        <th class="text-end">Total Pendapatan (Rp)</th>
                        <th>Tanggal Jual</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($penjualan_data as $item) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <div class="user-info">
                                    <?php 
                                        $nama = $item['nama_penjual'];
                                        $inisial = strtoupper(substr($nama, 0, 1));
                                    ?>
                                    <div class="user-avatar" style="background-color: #<?= substr(md5($nama), 0, 6); ?>;"><?= $inisial ?></div>
                                    <span class="font-weight-bold text-dark"><?= $nama; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-komoditas" style="background-color: #<?= substr(md5($item['komoditas']), 5, 6); ?>1A; color: #<?= substr(md5($item['komoditas']), 5, 6); ?>;"><?= ucfirst($item['komoditas']); ?></span>
                            </td>
                            <td class="currency text-success"><?= number_format($item['total_pendapatan'], 0, ',', '.'); ?></td>
                            <td><?= date('d M Y', strtotime($item['tanggal_jual'])); ?></td>
                            <td>
                                <div class="btn-aksi-container">
                                    <!-- TOMBOL LIHAT BARU -->
                                    <button type="button" class="btn btn-aksi btn-aksi-info btn-lihat" 
                                            data-bs-toggle="modal" data-bs-target="#detailModal"
                                            data-penjual="<?= esc($item['nama_penjual']); ?>"
                                            data-komoditas="<?= esc($item['komoditas']); ?>"
                                            data-stok="<?= number_format($item['stok_terjual'], 2, ',', '.'); ?>"
                                            data-harga="Rp <?= number_format($item['harga_kg'], 0, ',', '.'); ?>"
                                            data-total="Rp <?= number_format($item['total_pendapatan'], 0, ',', '.'); ?>"
                                            data-tanggal="<?= date('d F Y', strtotime($item['tanggal_jual'])); ?>"
                                            data-catatan="<?= esc($item['catatan']); ?>">
                                        <i class="fas fa-eye"></i> <span>Lihat</span>
                                    </button>
                                    <a href="/penjualan/edit/<?= $item['id']; ?>" class="btn btn-aksi btn-aksi-warning"><i class="fas fa-edit"></i> <span>Edit</span></a>
                                    <a href="/penjualan/delete/<?= $item['id']; ?>" class="btn btn-aksi btn-aksi-danger" onclick="return confirm('Anda yakin?')"><i class="fas fa-trash"></i> <span>Hapus</span></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Awal: Modal untuk Detail Penjualan -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px; border:none;">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel"><i class="fas fa-receipt me-2"></i>Detail Transaksi Penjualan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="detail-item">
            <span class="detail-label">Penjual</span>
            <span class="detail-value" id="modalPenjual"></span>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="detail-item">
                    <span class="detail-label">Komoditas</span>
                    <span class="detail-value" id="modalKomoditas"></span>
                </div>
            </div>
            <div class="col-6">
                 <div class="detail-item">
                    <span class="detail-label">Tanggal Jual</span>
                    <span class="detail-value" id="modalTanggal"></span>
                </div>
            </div>
        </div>
         <div class="row">
            <div class="col-6">
                <div class="detail-item">
                    <span class="detail-label">Stok Terjual (Kg)</span>
                    <span class="detail-value" id="modalStok"></span>
                </div>
            </div>
            <div class="col-6">
                 <div class="detail-item">
                    <span class="detail-label">Harga /Kg</span>
                    <span class="detail-value" id="modalHarga"></span>
                </div>
            </div>
        </div>
        <hr>
         <div class="detail-item text-end">
            <span class="detail-label">TOTAL PENDAPATAN</span>
            <h4 class="detail-value fw-bold text-success" id="modalTotal"></h4>
        </div>
        <hr>
        <div class="detail-item">
            <span class="detail-label">Catatan</span>
            <div class="detail-note" id="modalCatatan">
                <!-- Catatan akan dimasukkan di sini -->
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Akhir: Modal untuk Detail Penjualan -->


<!-- JavaScript untuk fungsionalitas pencarian dan modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // FUNGSI PENCARIAN
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('penjualanTable');
    if(searchInput && table) {
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            for (let i = 0; i < rows.length; i++) {
                let found = false;
                const cells = rows[i].getElementsByTagName('td');
                for (let j = 0; j < cells.length - 1; j++) {
                    if (cells[j] && cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
                rows[i].style.display = found ? "" : "none";
            }
        });
    }

    // FUNGSI MODAL DETAIL
    const detailModal = document.getElementById('detailModal');
    if(detailModal) {
        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('modalPenjual').textContent = button.getAttribute('data-penjual');
            document.getElementById('modalKomoditas').textContent = button.getAttribute('data-komoditas');
            document.getElementById('modalTanggal').textContent = button.getAttribute('data-tanggal');
            document.getElementById('modalStok').textContent = button.getAttribute('data-stok');
            document.getElementById('modalHarga').textContent = button.getAttribute('data-harga');
            document.getElementById('modalTotal').textContent = button.getAttribute('data-total');
            
            const catatan = button.getAttribute('data-catatan');
            const modalCatatan = document.getElementById('modalCatatan');
            if (catatan.trim() === '') {
                modalCatatan.textContent = 'Tidak ada catatan.';
                modalCatatan.style.fontStyle = 'italic';
            } else {
                modalCatatan.textContent = catatan;
                modalCatatan.style.fontStyle = 'normal';
            }
        });
    }
});
</script>

<?= $this->endSection(); ?>

