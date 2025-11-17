<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    /* Menambahkan gaya agar form terlihat bagus */
    .form-container {
        max-width: 700px;
        margin: auto;
        animation: fadeIn 0.5s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .card-header h5 {
        font-weight: 600;
        color: #0d6efd;
    }
</style>

<div class="container-fluid px-4">
    <div class="form-container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Data Tanaman
                </h5>
            </div>
            <div class="card-body p-4">
                <!-- Arahkan form ke fungsi update di controller -->
                <form action="/tanaman/update/<?= $tanaman['id']; ?>" method="post">
                    <?= csrf_field(); ?> <!-- Keamanan CI4 -->
                    <input type="hidden" name="_method" value="POST"> <!-- Bisa juga 'PUT' jika rute Anda menggunakan 'put' -->

                    <div class="mb-3">
                        <label for="komoditas" class="form-label fw-bold">Komoditas</label>
                        <input type="text" class="form-control <?= (isset($validation) && $validation->hasError('komoditas')) ? 'is-invalid' : ''; ?>" id="komoditas" name="komoditas" value="<?= old('komoditas', $tanaman['komoditas']); ?>" required>
                        <?php if (isset($validation) && $validation->hasError('komoditas')) : ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('komoditas'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-bold">Lokasi</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= old('lokasi', $tanaman['lokasi']); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_tanam" class="form-label fw-bold">Tanggal Tanam</label>
                            <input type="date" class="form-control" id="tanggal_tanam" name="tanggal_tanam" value="<?= old('tanggal_tanam', $tanaman['tanggal_tanam']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="perkiraan_panen" class="form-label fw-bold">Perkiraan Panen</label>
                            <input type="date" class="form-control" id="perkiraan_panen" name="perkiraan_panen" value="<?= old('perkiraan_panen', $tanaman['perkiraan_panen']); ?>" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end">
                        <a href="/tanaman" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
```

