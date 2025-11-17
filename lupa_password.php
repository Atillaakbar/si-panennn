<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Reset Password - SI-Panen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Awal: Custom CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .reset-card {
            max-width: 900px;
            width: 100%;
            background-color: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 0.7s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Kolom Kiri (Visual) */
        .reset-visual {
            background: linear-gradient(135deg, #6a82fb 0%, #fc5c7d 100%);
            color: #fff;
            padding: 3rem 2.5rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .reset-visual .icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .reset-visual .title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .reset-visual .subtitle {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* Kolom Kanan (Formulir) */
        .reset-form {
            padding: 3rem 2.5rem;
        }
        
        /* Floating Labels dari Bootstrap 5 */
        .form-floating {
            position: relative;
        }
        .form-floating .form-control {
            height: calc(3.5rem + 2px);
            line-height: 1.25;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            padding-left: 3rem; /* Ruang untuk ikon */
        }
        .form-floating .form-control:focus {
            border-color: #6a82fb;
            box-shadow: 0 0 0 4px rgba(106, 130, 251, 0.15);
        }
        .form-floating > label { padding: 1rem 3rem; }
        .form-floating > .form-control-icon {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
            z-index: 3;
        }
        
        /* Tombol Toggle Password */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: #adb5bd;
        }
        
        /* Validasi Password */
        .password-validation {
            font-size: 0.8rem;
            transition: all 0.3s ease;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        .password-validation.show {
            max-height: 50px; /* Cukup besar untuk menampung teks */
            opacity: 1;
            margin-top: 5px;
        }
        
        /* Tombol Aksi */
        .btn-reset-primary {
            background: linear-gradient(45deg, #6a82fb, #fc5c7d);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.9rem 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(106, 130, 251, 0.3);
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-reset-primary:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(106, 130, 251, 0.4);
        }
        .btn-reset-primary:disabled {
             background: #bdc3c7;
             box-shadow: none;
        }
        .back-link {
            display: block;
            margin-top: 1.5rem;
            text-align: center;
            color: #7f8c8d;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover { color: #2c3e50; }
    </style>
    <!-- Akhir: Custom CSS -->
</head>
<body>
    <div class="reset-card">
        <div class="row g-0">
            <!-- Kolom Kiri (Visual) -->
            <div class="col-lg-5 reset-visual">
                <i class="fas fa-shield-alt icon"></i>
                <h3 class="title">Atur Ulang Password</h3>
                <p class="subtitle">Keamanan akun Anda adalah prioritas kami. Silakan buat password baru yang kuat.</p>
            </div>

            <!-- Kolom Kanan (Formulir) -->
            <div class="col-lg-7 reset-form">
                 <h3 class="mb-4 fw-bold text-center">Reset Password</h3>
                <form action="/resetpassword" method="post" id="resetForm">
                    <?= csrf_field(); ?>

                    <div class="form-floating mb-3">
                        <span class="form-control-icon"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                        <label for="username">Username</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                         <span class="form-control-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password Baru" required>
                        <label for="password">Password Baru</label>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                        <div id="password-feedback" class="password-validation text-danger"></div>
                    </div>

                     <div class="form-floating mb-3">
                        <span class="form-control-icon"><i class="fas fa-check-circle"></i></span>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Konfirmasi Password Baru" required>
                        <label for="password_confirm">Konfirmasi Password Baru</label>
                        <i class="fas fa-eye toggle-password" id="togglePasswordConfirm"></i>
                         <div id="confirm-feedback" class="password-validation text-danger"></div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-reset-primary" id="submitButton" disabled>
                            <i class="fas fa-key me-2"></i>Reset Password
                        </button>
                    </div>
                     <a href="/login" class="back-link">Kembali ke Login</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirm');
            const passwordFeedback = document.getElementById('password-feedback');
            const confirmFeedback = document.getElementById('confirm-feedback');
            const submitButton = document.getElementById('submitButton');
            const resetForm = document.getElementById('resetForm');

            function validatePasswords() {
                let isValid = true;
                
                // Validasi panjang password
                if (passwordInput.value.length > 0 && passwordInput.value.length < 8) {
                    passwordFeedback.textContent = 'Password harus minimal 8 karakter.';
                    passwordFeedback.classList.add('show');
                    isValid = false;
                } else {
                    passwordFeedback.classList.remove('show');
                }

                // Validasi kecocokan password
                if (confirmInput.value.length > 0 && passwordInput.value !== confirmInput.value) {
                    confirmFeedback.textContent = 'Password tidak cocok.';
                    confirmFeedback.classList.add('show');
                    isValid = false;
                } else {
                    confirmFeedback.classList.remove('show');
                }
                
                // Cek apakah semua field terisi dan valid
                if (isValid && passwordInput.value.length >= 8 && confirmInput.value === passwordInput.value) {
                    submitButton.disabled = false;
                } else {
                    submitButton.disabled = true;
                }
            }
            
            passwordInput.addEventListener('input', validatePasswords);
            confirmInput.addEventListener('input', validatePasswords);

            // Toggle visibilitas password
            function toggleVisibility(inputId, toggleId) {
                const input = document.getElementById(inputId);
                const toggle = document.getElementById(toggleId);
                toggle.addEventListener('click', function() {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    this.classList.toggle('fa-eye-slash');
                });
            }

            toggleVisibility('password', 'togglePassword');
            toggleVisibility('password_confirm', 'togglePasswordConfirm');
        });
    </script>
</body>
</html>

