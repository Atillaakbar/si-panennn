<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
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
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 2.5rem 3rem;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .form-header .icon {
        font-size: 2.5rem;
        color: #27ae60; /* Warna hijau untuk tanaman */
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

    /* Floating Labels dari Bootstrap 5 */
    .form-floating .form-control {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
        border-radius: 12px;
        border: 1px solid #dee2e6;
    }
    .form-floating .form-control:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.15);
    }
    .form-floating > label {
        padding: 1rem 1.25rem;
    }
    
    /* Tombol Aksi */
    .form-actions-simple {
        text-align: center;
        margin-top: 2.5rem;
    }
    .btn-save-primary {
        background: linear-gradient(45deg, #27ae60, #2ecc71);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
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
            <i class="fas fa-seedling icon"></i>
            <h3 class="title">Pencatatan Tanam Baru</h3>
            <p class="subtitle">Isi detail tanaman baru untuk memulai monitoring.</p>
        </div>

        <form action="/tanaman/store" method="post">
            <?= csrf_field(); ?>

            <div class="form-floating mb-4">
                <input type="text" class="form-control" id="komoditas" name="komoditas" placeholder="Nama Komoditas" required>
                <label for="komoditas">Nama Komoditas</label>
            </div>
            
            <div class="form-floating mb-4">
                <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Lokasi Tanam" required>
                <label for="lokasi">Lokasi Tanam</label>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                     <div class="form-floating">
                        <input type="date" class="form-control" id="tanggal_tanam" name="tanggal_tanam" placeholder="Tanggal Tanam" required>
                        <label for="tanggal_tanam">Tanggal Tanam</label>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="date" class="form-control" id="perkiraan_panen" name="perkiraan_panen" placeholder="Perkiraan Tanggal Panen" required>
                        <label for="perkiraan_panen">Perkiraan Panen</label>
                    </div>
                </div>
            </div>

            <div class="form-actions-simple">
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Data Tanaman
                </button>
                <a href="/tanaman" class="cancel-link">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>
