<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #F8F9FC;
    }

    .report-center-container {
        max-width: 800px;
        margin: 3rem auto;
        animation: fadeIn 0.7s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .report-card-main {
        background-color: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 2.5rem 3rem;
    }

    .step-header {
        font-size: 1rem;
        font-weight: 600;
        color: #4a90e2;
        text-transform: uppercase;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }
    .step-header .step-number {
        background-color: #4a90e2;
        color: #fff;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        margin-right: 0.75rem;
    }

    /* Kartu Pilihan Jenis Laporan */
    .report-type-chooser {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .report-type-card {
        border: 2px solid #e3e6f0;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .report-type-card:hover {
        transform: translateY(-5px);
        border-color: #4a90e2;
    }
    .report-type-card .icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: #4a90e2;
    }
    .report-type-card .title {
        font-weight: 600;
        color: #2c3e50;
    }
    /* Sembunyikan radio button asli */
    .report-type-chooser input[type="radio"] {
        display: none;
    }
    /* Gaya saat radio button terpilih */
    .report-type-chooser input[type="radio"]:checked + .report-type-card {
        border-color: #4a90e2;
        background-color: #f0f8ff;
        box-shadow: 0 4px 15px rgba(74, 144, 226, 0.1);
    }
    
    hr.step-divider {
        margin: 2.5rem 0;
        border-top: 1px solid #e3e6f0;
    }

    /* Tombol Aksi */
    .action-area { text-align: center; }
    .action-buttons {
        display: inline-flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
    }
    .btn-report {
        font-weight: 600;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        border: none;
    }
    .btn-report:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .btn-preview { background-color: #6c757d; color: #fff; }
    .btn-pdf { background-color: #e74c3c; color: #fff; }
    .btn-excel { background-color: #27ae60; color: #fff; }

</style>
<!-- Akhir: Custom CSS -->

<div class="report-center-container">
    <div class="card report-card-main">
        <form action="/laporan/preview" method="post" target="_blank">
            <?= csrf_field(); ?>
            
            <!-- Langkah 1: Pilih Jenis Laporan -->
            <div class="step">
                <h5 class="step-header">
                    <span class="step-number">1</span> Pilih Jenis Laporan
                </h5>
                <div class="report-type-chooser">
                    <label>
                        <input type="radio" name="jenis_laporan" value="panen" checked>
                        <div class="report-type-card">
                            <i class="fas fa-tractor icon"></i>
                            <span class="title">Laporan Panen</span>
                        </div>
                    </label>
                    <label>
                        <input type="radio" name="jenis_laporan" value="penjualan">
                        <div class="report-type-card">
                            <i class="fas fa-chart-line icon"></i>
                            <span class="title">Laporan Penjualan</span>
                        </div>
                    </label>
                </div>
            </div>

            <hr class="step-divider">

            <!-- Langkah 2: Tentukan Rentang Tanggal -->
            <div class="step">
                <h5 class="step-header">
                     <span class="step-number">2</span> Tentukan Rentang Tanggal
                </h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_mulai" class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai" required>
                    </div>
                    <div class="col-md-6 mb-3">
                         <label for="tanggal_selesai" class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai" required>
                    </div>
                </div>
            </div>

            <hr class="step-divider">

             <!-- Langkah 3: Hasilkan Laporan -->
            <div class="step action-area">
                 <h5 class="step-header" style="justify-content: center;">
                     <span class="step-number">3</span> Hasilkan Laporan
                </h5>
                <div class="action-buttons">
                    <button type="submit" class="btn btn-report btn-preview">
                        <i class="fas fa-eye"></i> Lihat Preview
                    </button>
                    <button type="submit" formaction="/laporan/pdf" class="btn btn-report btn-pdf">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button>
                    <button type="submit" formaction="/laporan/excel" class="btn btn-report btn-excel">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>

