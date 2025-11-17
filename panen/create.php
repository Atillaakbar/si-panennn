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
        color: #3498db;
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

    .form-floating .form-control {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
        border-radius: 12px;
        border: 1px solid #dee2e6;
    }
    .form-floating .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
    }
    .form-floating > label {
        padding: 1rem 1.25rem;
    }
    
    .form-actions-simple {
        text-align: center;
        margin-top: 2.5rem;
    }
    .btn-save-primary {
        background: linear-gradient(45deg, #3498db, #2980b9);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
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
            <i class="fas fa-tractor icon"></i>
            <h3 class="title">Catat Panen Baru</h3>
            <p class="subtitle">Isi detail panen pada form di bawah ini.</p>
        </div>

        <form action="/panen/store" method="post">
            <?= csrf_field(); ?>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="komoditas" name="komoditas" placeholder="Nama Komoditas" required>
                        <label for="komoditas">Nama Komoditas</label>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah Panen (Ton)" required>
                        <label for="jumlah">Jumlah Panen (Ton)</label>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                     <div class="form-floating">
                        <input type="date" class="form-control" id="tanggal_panen" name="tanggal_panen" placeholder="Tanggal Panen" required>
                        <label for="tanggal_panen">Tanggal Panen</label>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <!-- PERHATIKAN: Nama input ini adalah 'lokasi', sesuai error. -->
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Lokasi Panen" required>
                        <label for="lokasi">Lokasi Panen</label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Catatan" id="catatan" name="catatan" style="height: 100px"></textarea>
                    <label for="catatan">Catatan (Opsional)</label>
                </div>
            </div>

            <div class="form-actions-simple">
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Data Panen
                </button>
                <a href="/panen" class="cancel-link">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>

