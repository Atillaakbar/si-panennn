<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
    }

    .profile-container {
        max-width: 1100px;
        margin: 2rem auto;
        animation: fadeIn 0.7s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .profile-card {
        background-color: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    }

    .form-section {
        padding: 2.5rem 3rem;
    }
    .form-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 2rem;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 1rem;
    }
    
    .form-control[readonly] {
        background-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.8;
    }
    
    .btn-save-primary {
        background: linear-gradient(45deg, #667eea, #764ba2);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
</style>
<!-- Akhir: Custom CSS -->

<div class="profile-container">
    <div class="card profile-card">
        <div class="form-section">
            <h3 class="form-title">A. Data Mahasiswa</h3>

            <!-- Tampilkan notifikasi -->
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')) : ?>
                 <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <p class="mb-0"><?= esc($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="/profil/update" method="post">
                <?= csrf_field(); ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="npm" class="form-label">NPM</label>
                        <input type="text" class="form-control" id="npm" value="<?= esc($user['npm']); ?>" readonly>
                        <div class="form-text">Data ini diatur oleh Administrator.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= old('nama_lengkap', $user['nama_lengkap']); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $user['email']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= old('tanggal_lahir', $user['tanggal_lahir']); ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= old('tempat_lahir', $user['tempat_lahir']); ?>">
                    </div>
                     <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="Laki-Laki" <?= ($user['jenis_kelamin'] == 'Laki-Laki') ? 'selected' : '' ?>>Laki-Laki</option>
                            <option value="Perempuan" <?= ($user['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="program_studi" class="form-label">Program Studi</label>
                        <input type="text" class="form-control" id="program_studi" value="<?= esc($user['program_studi']); ?>" readonly>
                         <div class="form-text">Data ini diatur oleh Administrator.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" value="<?= esc($user['jurusan']); ?>" readonly>
                         <div class="form-text">Data ini diatur oleh Administrator.</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nomor_handphone" class="form-label">Nomor Handphone</label>
                        <input type="text" class="form-control" id="nomor_handphone" name="nomor_handphone" value="<?= old('nomor_handphone', $user['nomor_handphone']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" value="<?= old('alamat', $user['alamat']); ?>" required>
                    </div>
                </div>
                 <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" class="form-control" id="nik" value="<?= esc($user['nik']); ?>" readonly>
                         <div class="form-text">Data ini diatur oleh Administrator.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Agama</label>
                        <select name="agama" class="form-select">
                            <option value="Islam" <?= ($user['agama'] == 'Islam') ? 'selected' : '' ?>>Islam</option>
                            <option value="Kristen" <?= ($user['agama'] == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                            <option value="Katolik" <?= ($user['agama'] == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                            <option value="Hindu" <?= ($user['agama'] == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                            <option value="Buddha" <?= ($user['agama'] == 'Buddha') ? 'selected' : '' ?>>Buddha</option>
                            <option value="Konghucu" <?= ($user['agama'] == 'Konghucu') ? 'selected' : '' ?>>Konghucu</option>
                        </select>
                    </div>
                </div>

                <hr class="my-4">
                 <h3 class="form-title" style="font-size: 1.5rem; border: none;">B. Ganti Kata Sandi</h3>
                <p class="text-muted small">Kosongkan jika Anda tidak ingin mengubah password.</p>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password Baru">
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Konfirmasi Password Baru">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-save-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

