<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>SI-Panen - Dashboard</title>
        
        <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        
        <!-- Awal: Custom CSS -->
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

            body, .sb-nav-fixed {
                font-family: 'Poppins', sans-serif;
            }

            .navbar-clock {
                color: rgba(255, 255, 255, 0.75);
                font-weight: 500;
                font-size: 0.9rem;
            }
            
            /* ============================================== */
            /* == PERUBAHAN UTAMA: DESAIN SIDEBAR PREMIUM == */
            /* ============================================== */

            .sb-sidenav-dark {
                background-color: #1e293b; 
            }
            .sb-sidenav-dark .sb-sidenav-menu .sb-sidenav-menu-heading {
                color: #64748b; 
                font-size: 0.7rem;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link {
                color: #cbd5e1; 
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link .sb-nav-link-icon {
                color: #94a3b8;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link:hover {
                background-color: #334155;
                color: #ffffff;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link.active {
                color: #ffffff; 
                font-weight: 500;
                background-color: #334155;
                border-left: 4px solid;
                border-image-slice: 1;
                border-image-source: linear-gradient(180deg, #4a90e2, #50e3c2);
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link.active .sb-nav-link-icon {
                color: #ffffff;
            }

            /* PERUBAHAN: Menambahkan gaya untuk logo di navbar */
            .navbar-brand-logo {
                height: 30px; /* Atur tinggi logo */
                width: auto;
                margin-right: 0.5rem; /* Jarak antara logo dan teks */
                vertical-align: middle;
            }
        </style>
        <!-- Akhir: Custom CSS -->
    </head>
    <body class="sb-nav-fixed">
        
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- PERUBAHAN: Menambahkan <img> untuk logo -->
            <a class="navbar-brand ps-3" href="/dashboard">
                <!-- Ganti /assets/img/logo.png dengan path ke logo Anda -->
                <img src="/assets/img/logopolinela.png" alt="Logo" class="navbar-brand-logo">
                SI-Panen
            </a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            
            <div class="d-none d-md-inline-block ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="navbar-clock" id="clock"></div>
            </div>
            
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user fa-fw"></i> <?= session()->get('nama_lengkap'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                         <li><h6 class="dropdown-header">Logged in as: <?= ucfirst(session()->get('role')); ?></h6></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="/profil">Profil</a></li>
                        <li><a class="dropdown-item" href="/logout">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                             <div class="sb-sidenav-menu-heading">Utama</div>
                            <a class="nav-link <?= (uri_string() == 'dashboard') ? 'active' : '' ?>" href="/dashboard">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">Manajemen Data</div>
                            <a class="nav-link <?= (uri_string() == 'panen/create') ? 'active' : '' ?>" href="/panen/create">
                                <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div>
                                Input Data Panen
                            </a>
                            <a class="nav-link <?= (uri_string() == 'panen') ? 'active' : '' ?>" href="/panen">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Manajemen Panen
                            </a>
                            <a class="nav-link <?= (uri_string() == 'penjualan') ? 'active' : '' ?>" href="/penjualan">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                                Monitoring Penjualan
                            </a>
                            <a class="nav-link <?= (strpos(uri_string(), 'tanaman') !== false) ? 'active' : '' ?>" href="/tanaman">
                                <div class="sb-nav-link-icon"><i class="fas fa-seedling"></i></div>
                                Grafik Perkembangan
                            </a>

                            <div class="sb-sidenav-menu-heading">Lainnya</div>
                            <a class="nav-link <?= (uri_string() == 'laporan') ? 'active' : '' ?>" href="/laporan">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Laporan & Analisis
                            </a>
                            
                            <?php if (session()->get('role') == 'admin'): ?>
                            <a class="nav-link <?= (strpos(uri_string(), 'admin/users') !== false) ? 'active' : '' ?>" href="/admin/users">
                                <div class="sb-nav-link-icon"><i class="fas fa-users-cog"></i></div>
                                Manajemen Pengguna
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
            </div>

            <div id="layoutSidenav_content">
                <main>
                    <?= $this->renderSection('content'); ?>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; SI-Panen <?= date('Y'); ?></div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/js/scripts.js"></script>
        <script>
            // Script jam digital (tetap sama)
            function updateClock() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                const clockElement = document.getElementById('clock');
                if(clockElement) {
                    clockElement.textContent = `Waktu Saat Ini: ${hours}:${minutes}:${seconds}`;
                }
            }
            setInterval(updateClock, 1000);
            updateClock();
        </script>
    </body>
</html>

