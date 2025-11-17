<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', sans-serif;
        background-color: #F8F9FC;
    }

    .form-container-simple {
        max-width: 600px;
        margin: 3rem auto;
        animation: fadeIn 0.7s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .card-simple {
        background-color: #ffffff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        padding: 2.5rem;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .form-header .icon {
        font-size: 2.5rem;
        color: #f39c12; /* Warna kuning untuk edit */
        margin-bottom: 1rem;
    }
    .form-header .title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
    }
    .form-header .subtitle {
        font-size: 1rem;
        color: #7f8c8d;
    }

    .form-floating .form-control, .form-select {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
        border-radius: 12px;
        border: 1px solid #dee2e6;
    }
    .form-floating .form-control:focus, .form-select:focus {
        border-color: #f39c12;
        box-shadow: 0 0 0 4px rgba(243, 156, 18, 0.15);
    }
    .form-floating > label {
        padding: 1rem 1.25rem;
    }
    
    .form-actions-simple {
        text-align: center;
        margin-top: 2.5rem;
    }
    .btn-save-primary {
        background: linear-gradient(45deg, #f39c12, #e67e22);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(243, 156, 18, 0.4);
    }
    .cancel-link {
        display: block;
        margin-top: 1.5rem;
        color: #7f8c8d;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }
    .cancel-link:hover {
        color: #2c3e50;
    }
</style>
<!-- Akhir: Custom CSS -->

<div class="form-container-simple">
    <div class="card card-simple">
        <div class="form-header">
            <i class="fas fa-edit icon"></i>
            <h3 class="title">Edit Data Penjualan</h3>
            <p class="subtitle">Perbarui detail transaksi penjualan di bawah ini.</p>
        </div>

        <form action="/penjualan/update/<?= $penjualan['id']; ?>" method="post">
            <?= csrf_field(); ?>

            <div class="mb-4">
                <label for="id_panen" class="form-label fw-bold">Komoditas (Hasil Panen)</label>
                <select class="form-select" id="id_panen" name="id_panen" required>
                    <option value="">Pilih Hasil Panen...</option>
                    <?php foreach ($panen_list as $panen) : ?>
                        <option value="<?= $panen['id']; ?>" <?= ($panen['id'] == $penjualan['id_panen']) ? 'selected' : ''; ?>>
                            <?= esc($panen['komoditas']); ?> - Panen <?= date('d M Y', strtotime($panen['tanggal_panen'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="jumlah_kg_terjual" name="jumlah_kg_terjual" placeholder="Jumlah Terjual (Kg)" value="<?= old('jumlah_kg_terjual', $penjualan['jumlah_kg_terjual']); ?>" required>
                        <label for="jumlah_kg_terjual">Jumlah Terjual (Kg)</label>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="harga_per_kg" name="harga_per_kg" placeholder="Harga /Kg (Rp)" value="<?= old('harga_per_kg', $penjualan['harga_per_kg']); ?>" required>
                        <label for="harga_per_kg">Harga /Kg (Rp)</label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                 <div class="form-floating">
                    <input type="date" class="form-control" id="tanggal_penjualan" name="tanggal_penjualan" placeholder="Tanggal Penjualan" value="<?= old('tanggal_penjualan', $penjualan['tanggal_penjualan']); ?>" required>
                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Catatan" id="catatan" name="catatan" style="height: 100px"><?= old('catatan', $penjualan['catatan']); ?></textarea>
                    <label for="catatan">Catatan (Opsional)</label>
                </div>
            </div>

            <div class="form-actions-simple">
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="/penjualan" class="cancel-link">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>
