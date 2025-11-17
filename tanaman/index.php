<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS Lanjutan -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body, .container-fluid, .btn, .card, .table {
        font-family: 'Inter', sans-serif;
        background-color: #F8F9FC;
    }

    /* Header Halaman */
    .page-header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid #e3e6f0; }
    .page-title { font-size: 1.75rem; font-weight: 700; color: #2c3e50; margin-bottom: 0.25rem; }
    .page-subtitle { font-size: 0.9rem; color: #7f8c8d; margin-top: 0; }
    .breadcrumb-modern { background-color: transparent; padding: 0; margin: 0; }
    .breadcrumb-modern .breadcrumb-item a { color: #3498db; text-decoration: none; font-weight: 500;}
    .breadcrumb-modern .breadcrumb-item.active { color: #6c757d; font-weight: 500; }

    /* Kartu Statistik */
    .stat-card { border: none; border-left: 4px solid #3498db; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); transition: all 0.3s ease; background-color: #fff; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .stat-card .card-body { display: flex; justify-content: space-between; align-items: center; }
    .stat-card-title { font-size: 0.9rem; font-weight: 600; color: #3498db; text-transform: uppercase; margin-bottom: 5px;}
    .stat-card-value { font-size: 1.8rem; font-weight: 700; color: #2c3e50; }
    .stat-card-icon { font-size: 2.5rem; color: #e3e6f0; }
    .stat-card.border-success { border-left-color: #2ecc71; }
    .stat-card.border-success .stat-card-title { color: #2ecc71; }
    .stat-card.border-warning { border-left-color: #f1c40f; }
    .stat-card.border-warning .stat-card-title { color: #f1c40f; }

    /* ==============================================================
      == Awal: CSS BARU untuk Tombol "Catat Tanam Baru" yang Menonjol ==
      ===============================================================
    */
    .btn-cta {
        background: linear-gradient(45deg, #3498db, #2980b9);
        border: none;
        border-radius: 20px;
        color: #fff;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        transition: all 0.3s ease;
    }
    .btn-cta:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.5);
    }
    .btn-cta .fas {
        margin-right: 0.5rem;
    }
    /* ==============================================================
      == Akhir: CSS BARU untuk Tombol ==
      ===============================================================
    */

    /* Kontrol Tabel */
    .search-form .form-control { border-radius: 20px; padding-left: 2rem; border-color: #e3e6f0;}
    .search-form .fa-search { position: absolute; left: 0.8rem; top: 0.8rem; color: #bdc3c7; }

    /* Tabel Utama */
    .table-wrapper { animation: fadeIn 0.8s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .table thead th { background-color: #F8F9FC; border: none; color: #7f8c8d; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; }
    .table tbody tr { background-color: #fff; border-bottom: 1px solid #f0f0f0; transition: background-color 0.2s ease; }
    .table tbody tr:last-child { border-bottom: none; }
    .table tbody tr:hover { background-color: #f1f5f9; }
    .table tbody td { border: none; vertical-align: middle; padding: 1rem; }
    
    /* Progress Bar Panen */
    .progress { height: 8px; border-radius: 4px; background-color: #e9ecef; }
    .progress-bar { background: linear-gradient(90deg, #3498db, #2ecc71); border-radius: 4px; }
    .progress-info { font-size: 0.8rem; color: #6c757d; font-weight: 500; }

    /* Elemen Lain */
    .user-info { display: flex; align-items: center; }
    .user-avatar { width: 40px; height: 40px; border-radius: 12px; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 12px; }
    .badge-komoditas { padding: 0.4em 0.8em; border-radius: 8px; font-weight: 500; font-size: 0.8rem; }
    .badge-padi { background-color: #eaf5ff; color: #3498db; }
    .badge-keledai { background-color: #fff8e7; color: #f39c12; }
    .badge-lainnya { background-color: #ecf0f1; color: #7f8c8d; }
    .btn-aksi-container { display: flex; gap: 0.5rem; }
    .btn-aksi { padding: 0.5rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; transition: all 0.2s ease-in-out; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .btn-aksi:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .btn-aksi-info { background-color: #eaf5ff; color: #3498db; }
    .btn-aksi-warning { background-color: #fff8e7; color: #f39c12; }
    .btn-aksi-danger { background-color: #fff1f2; color: #e74c3c; }
</style>
<!-- Akhir: Custom CSS Lanjutan -->

<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="page-header mt-4 mb-4">
        <div>
            <h1 class="page-title">Monitoring Tanaman</h1>
            <p class="page-subtitle">Dasbor analitik untuk data perkembangan tanaman aktif.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-modern">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            </ol>
        </nav>
    </div>

    <!-- Kartu Statistik -->
    <?php
        $totalTanaman = count($tanaman_aktif);
        $komoditasUnik = ($totalTanaman > 0) ? count(array_unique(array_column($tanaman_aktif, 'komoditas'))) : 0;
        $panenTerdekat = 'N/A';
        if($totalTanaman > 0) {
            $dates = array_column($tanaman_aktif, 'perkiraan_panen');
            usort($dates, function($a, $b) { return strtotime($a) - strtotime($b); });
            $panenTerdekat = date('d M Y', strtotime($dates[0]));
        }
    ?>
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-success">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Total Tanaman Aktif</div>
                        <div class="stat-card-value"><?= $totalTanaman ?></div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-leaf"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-warning">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Jenis Komoditas</div>
                        <div class="stat-card-value"><?= $komoditasUnik ?></div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-seedling"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card border-info">
                <div class="card-body">
                    <div>
                        <div class="stat-card-title">Panen Terdekat</div>
                        <div class="stat-card-value"><?= $panenTerdekat ?></div>
                    </div>
                    <div class="stat-card-icon"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Utama -->
    <div class="card mb-4" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h6 class="m-0 font-weight-bold text-dark">Daftar Tanaman</h6>
            <!-- 
                =====================================================================
                == Awal: Perubahan HTML untuk Tombol "Catat Tanam Baru" yang Menonjol ==
                ======================================================================
            -->
             <a href="/tanaman/create" class="btn btn-cta">
                <i class="fas fa-plus"></i>
                Catat Tanam Baru
            </a>
            <!-- ===============================
                == Akhir: Perubahan HTML ==
                ================================
            -->
        </div>
        <div class="card-body">
            <div class="table-controls mb-3">
                 <div class="search-form position-relative">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari berdasarkan pengguna, komoditas, atau lokasi...">
                </div>
            </div>

            <div class="table-responsive table-wrapper">
                <table id="tanamanTable" class="table align-middle">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Komoditas</th>
                            <th>Progress Panen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tanaman_aktif as $item) : ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <?php 
                                            $nama = $item['nama_lengkap'] ?? session()->get('nama_lengkap');
                                            $inisial = strtoupper(substr($nama, 0, 1));
                                        ?>
                                        <div class="user-avatar" style="background-color: #<?= substr(md5($nama), 0, 6); ?>;"><?= $inisial ?></div>
                                        <div>
                                            <div class="font-weight-bold text-dark"><?= $nama; ?></div>
                                            <div class="small text-muted"><?= $item['lokasi']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                        $komoditas = strtolower($item['komoditas']);
                                        $badgeClass = 'badge-lainnya';
                                        if ($komoditas == 'padi') $badgeClass = 'badge-padi';
                                        if ($komoditas == 'keledai') $badgeClass = 'badge-keledai';
                                    ?>
                                    <span class="badge-komoditas <?= $badgeClass; ?>"><?= ucfirst($item['komoditas']); ?></span>
                                </td>
                                <td>
                                     <?php
                                        $tanam = new DateTime($item['tanggal_tanam']);
                                        $panen = new DateTime($item['perkiraan_panen']);
                                        $sekarang = new DateTime();
                                        $totalDurasi = max(1, $tanam->diff($panen)->days);
                                        $sudahBerjalan = $tanam->diff($sekarang)->days;
                                        $progress = min(100, ($sudahBerjalan / $totalDurasi) * 100);
                                    ?>
                                    <div class="progress-info">Tanam: <?= date('d M Y', strtotime($item['tanggal_tanam'])); ?></div>
                                    <div class="progress my-1">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                     <div class="progress-info">Panen: <?= date('d M Y', strtotime($item['perkiraan_panen'])); ?></div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-aksi-container">
                                        <a href="/tanaman/show/<?= $item['id']; ?>" class="btn btn-aksi btn-aksi-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                            <span>Lihat</span>
                                        </a>
                                        <a href="/tanaman/edit/<?= $item['id']; ?>" class="btn btn-aksi btn-aksi-warning" title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>
                                        <a href="/tanaman/hapus/<?= $item['id']; ?>" class="btn btn-aksi btn-aksi-danger" title="Hapus Data" onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                            <span>Hapus</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk fungsionalitas pencarian -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('tanamanTable');
    if (table) {
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            for (let i = 0; i < rows.length; i++) {
                let rowText = rows[i].textContent.toLowerCase();
                if (rowText.indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        });
    }
});
</script>

<?= $this->endSection(); ?>

