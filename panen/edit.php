<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-pencil-square me-2"></i> Form Edit Data Hasil Panen</h6>
        </div>
        <div class="card-body">

            <!-- Arahkan form ke rute 'panen/update' dengan ID panen -->
            <form action="/panen/update/<?= $panen['id'] ?>" method="post">
                <?= csrf_field() ?> <!-- Keamanan CodeIgniter -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="komoditas" class="form-label">Nama Komoditas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <!-- Tampilkan data lama di 'value' -->
                                <input type="text" class="form-control" id="komoditas" name="komoditas" value="<?= esc($panen['komoditas']) ?>" required autofocus>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Panen (Ton)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-basket2"></i></span>
                                <input type="number" step="0.01" class="form-control" id="jumlah" name="jumlah" value="<?= esc($panen['jumlah']) ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_panen" class="form-label">Tanggal Panen</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" class="form-control" id="tanggal_panen" name="tanggal_panen" value="<?= esc($panen['tanggal_panen']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Panen</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= esc($panen['lokasi']) ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label">Catatan (Opsional)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                        <!-- 'textarea' tidak menggunakan 'value', jadi kita letakkan di antara tag -->
                        <textarea class="form-control" id="catatan" name="catatan" rows="3"><?= esc($panen['catatan']) ?></textarea>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="/panen" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning"> <!-- Warna kuning untuk edit -->
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

