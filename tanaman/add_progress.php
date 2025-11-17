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
        color: #50e3c2; /* Warna toska untuk progres */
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
        border-color: #50e3c2;
        box-shadow: 0 0 0 4px rgba(80, 227, 194, 0.15);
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
        background: linear-gradient(45deg, #50e3c2, #4a90e2);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(80, 227, 194, 0.3);
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(80, 227, 194, 0.4);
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
            <i class="fas fa-chart-bar icon"></i>
            <h3 class="title">Catatan Perkembangan</h3>
            <p class="subtitle">Tambahkan progres mingguan untuk tanaman Anda.</p>
        </div>

        <form action="/tanaman/store_progress" method="post">
            <?= csrf_field(); ?>
            <!-- Input tersembunyi untuk ID tanaman -->
            <input type="hidden" name="id_tanaman" value="<?= $id_tanaman; ?>">

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="minggu_ke" name="minggu_ke" placeholder="Minggu ke-" required>
                        <label for="minggu_ke">Minggu ke-</label>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="form-floating">
                        <input type="date" class="form-control" id="tanggal_catatan" name="tanggal_catatan" placeholder="Tanggal Pencatatan" value="<?= date('Y-m-d'); ?>" required>
                        <label for="tanggal_catatan">Tanggal Pencatatan</label>
                    </div>
                </div>
            </div>

            <div class="form-floating mb-4">
                <input type="number" step="0.1" class="form-control" id="tinggi_tanaman_cm" name="tinggi_tanaman_cm" placeholder="Tinggi Tanaman (cm)" required>
                <label for="tinggi_tanaman_cm">Tinggi Tanaman (cm)</label>
            </div>
            
            <div class="form-floating mb-4">
                <textarea class="form-control" placeholder="Kondisi & Catatan Tanaman" id="kondisi" name="kondisi" style="height: 120px" required></textarea>
                <label for="kondisi">Kondisi & Catatan Tanaman</label>
            </div>

            <div class="form-actions-simple">
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Catatan
                </button>
                <a href="/tanaman/show/<?= $id_tanaman; ?>" class="cancel-link">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>
