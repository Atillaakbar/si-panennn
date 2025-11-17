<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - SI-Panen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Awal: Custom CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden; /* Mencegah blob keluar layar */
            position: relative;
        }

        /* Latar Belakang Abstrak */
        .shape-blob {
            background: linear-gradient(135deg, #4a90e2 0%, #50e3c2 100%);
            height: 350px;
            width: 350px;
            border-radius: 50%;
            position: absolute;
            filter: blur(100px);
            z-index: 0;
        }
        .shape-blob.one { top: -100px; left: -150px; }
        .shape-blob.two { bottom: -150px; right: -150px; background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }

        /* Kartu Login Glassmorphism */
        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 3rem;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            animation: fadeIn 0.7s ease-out;
            z-index: 1;
        }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .login-header .logo {
            width: 70px;
            height: 70px;
            margin-bottom: 1rem;
        }
        .login-header .title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
        }
        .login-header .subtitle {
            font-size: 1rem;
            color: #475569;
        }

        /* Input Field */
        .form-control {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            color: #1e293b;
        }
        .form-control::placeholder { color: #94a3b8; }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.7);
            border-color: rgba(74, 144, 226, 0.5);
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
        }
        .form-label {
            font-weight: 500;
            color: #334155;
        }
        
        /* Tombol Aksi */
        .btn-login-primary {
            background: #2c3e50;
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.9rem 2.5rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-login-primary:hover {
            background: #34495e;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.2);
        }
        .forgot-password-link {
            display: block;
            text-align: right;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }
    </style>
    <!-- Akhir: Custom CSS -->
</head>
<body>
    <div class="shape-blob one"></div>
    <div class="shape-blob two"></div>

    <div class="login-card">
        <div class="login-header">
            <!-- Ganti path ini dengan path ke logo Anda -->
            <img src="/assets/img/logopolinela.png" alt="Logo SI-Panen" class="logo">
            <h2 class="title">Selamat Datang</h2>
            <p class="subtitle">Silakan masuk ke akun SI-Panen Anda.</p>
        </div>

        <!-- Notifikasi Error -->
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger" role="alert">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="post">
            <?= csrf_field(); ?>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username Anda" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password Anda" required>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="/lupapassword" class="forgot-password-link">Lupa password?</a>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-login-primary">
                    MASUK
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

