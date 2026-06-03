<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> - SIMKVI</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    
    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 70px;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f9fafb;
            --bg-sidebar: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --card-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar Style */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--bg-sidebar);
            border-right: none;
            box-shadow: 4px 0 20px rgba(0,0,0,0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
            display: flex;
            flex-direction: column;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 2rem;
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar-content::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-content::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-content::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }
        .sidebar-content::-webkit-scrollbar-thumb:hover {
            background: #d1d5db;
        }

        .sidebar-header {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            margin-bottom: 0.5rem;
        }

        .nav-category {
            padding: 1.25rem 1.75rem 0.5rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-uppercase;
            letter-spacing: 0.08rem;
            color: #adb5bd;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1.25rem;
            color: #4b5563;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            border-radius: 0.75rem;
            margin: 0.125rem 1rem;
            position: relative;
        }

        .nav-link i {
            font-size: 1.1rem;
            margin-right: 0.85rem;
            width: 20px;
            text-align: center;
            color: #9ca3af;
            transition: all 0.2s;
        }

        .nav-link:hover {
            color: var(--primary-color);
            background-color: #f5f3ff;
        }

        .nav-link:hover i {
            color: var(--primary-color);
            transform: translateX(2px);
        }

        .nav-link.active {
            color: var(--primary-color);
            background-color: #f5f3ff;
            font-weight: 600;
        }

        .nav-link.active i {
            color: var(--primary-color);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: -1rem;
            top: 0.5rem;
            bottom: 0.5rem;
            width: 4px;
            background-color: var(--primary-color);
            border-radius: 0 4px 4px 0;
        }

        /* Main Content Style */
        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
            background-color: #fdfdfd;
        }

        /* Topbar Style */
        .topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .main-container {
            padding: 2rem;
            flex: 1;
        }

        /* Card Style */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
        }

        /* DataTables Custom Style */
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter {
            padding: 1.25rem 1.25rem 0.75rem 1.25rem;
        }

        .dataTables_wrapper .dataTables_info, 
        .dataTables_wrapper .dataTables_paginate {
            padding: 1rem 1.25rem 1.25rem 1.25rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.4rem 0.75rem;
            margin-left: 0.5rem;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.35rem 2rem 0.35rem 0.75rem;
            font-size: 0.875rem;
        }

        .table.dataTable {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            border-collapse: collapse !important;
        }

        .table.dataTable thead th {
            background-color: #f9fafb !important;
            padding: 1rem !important;
            border-bottom: 1px solid var(--border-color) !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.025em !important;
        }

        .table.dataTable td {
            padding: 1rem !important;
            border-bottom: 1px solid #f3f4f6 !important;
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .page-link {
            color: var(--text-main);
            border-radius: 0.5rem !important;
            margin: 0 2px;
            padding: 0.4rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid var(--border-color);
        }

        .page-link:hover {
            background-color: #f5f3ff;
            color: var(--primary-color);
        }

        .dataTables_info {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        /* Select2 Premium Styling */
        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--border-color) !important;
            border-radius: 0.5rem !important;
            min-height: 42px !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: none !important;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
            padding: 0 0.5rem !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 4px !important;
            align-items: center !important;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            background-color: var(--primary-color) !important;
            color: white !important;
            border: none !important;
            border-radius: 0.375rem !important;
            padding: 2px 10px !important;
            margin: 0 !important;
            font-size: 0.8rem !important;
            font-weight: 500 !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
            color: white !important;
            border: none !important;
            margin-right: 5px !important;
            padding: 0 !important;
            opacity: 0.7 !important;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
            opacity: 1 !important;
            background: transparent !important;
        }

        .select2-dropdown {
            border: 1px solid var(--border-color) !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            overflow: hidden !important;
            margin-top: 5px !important;
        }

        .select2-results__option {
            padding: 0.6rem 1rem !important;
            font-size: 0.9rem !important;
        }

        .select2-results__option--highlighted[aria-selected] {
            background-color: var(--primary-color) !important;
        }

        /* Button Style */
            background-color: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem;
        }

        /* Button Style */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            border-radius: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        /* Footer Style */
        footer {
            background: white;
            padding: 1.5rem 0;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        @media (max-width: 992px) {
            #sidebar {
                transform: translateX(calc(-1 * var(--sidebar-width)));
            }
            #content {
                margin-left: 0;
            }
            #sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <div class="d-flex align-items-center">
                <div class="bg-primary rounded-3 p-2 me-2">
                    <i class="bi bi-rocket-takeoff-fill text-white fs-5"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">SIMKVI</h5>
                    <small class="text-muted" style="font-size: 0.7rem;">ADMIN DASHBOARD</small>
                </div>
            </div>
        </div>
        
        <div class="sidebar-content">
            <div class="nav flex-column mt-2">
                <div class="nav-category">Utama</div>
                <a href="<?= base_url('dashboard') ?>" class="nav-link <?= url_is('dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                
                <?php if (auth()->user()->can('admin.access')): ?>
                <div class="nav-category">Administrasi</div>
                <a href="<?= base_url('users') ?>" class="nav-link <?= url_is('users*') ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i> Manajemen Pengguna
                </a>
                <?php endif; ?>

                <?php if (auth()->user()->can('data.view')): ?>
                <div class="nav-category">Kepegawaian & Akademik</div>
                <a href="<?= base_url('prodi') ?>" class="nav-link <?= url_is('prodi*') ? 'active' : '' ?>">
                    <i class="bi bi-building"></i> Data Prodi
                </a>
                <a href="<?= base_url('dosen') ?>" class="nav-link <?= url_is('dosen*') ? 'active' : '' ?>">
                    <i class="bi bi-person-workspace"></i> Data Dosen
                </a>
                <a href="<?= base_url('sertifikat-iduka') ?>" class="nav-link <?= url_is('sertifikat-iduka*') ? 'active' : '' ?>">
                    <i class="bi bi-patch-check-fill"></i> Sertifikat IDUKA
                </a>
                <a href="<?= base_url('tridarma') ?>" class="nav-link <?= url_is('tridarma*') ? 'active' : '' ?>">
                    <i class="bi bi-book-half"></i> Tridarma
                </a>
                <a href="<?= base_url('tendik') ?>" class="nav-link <?= url_is('tendik*') ? 'active' : '' ?>">
                    <i class="bi bi-person-badge-fill"></i> Data Tendik
                </a>
                <a href="<?= base_url('pkm') ?>" class="nav-link <?= url_is('pkm*') ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark-fill"></i> Data PKM
                </a>

                <div class="nav-category">Kesiswaan</div>
                <a href="<?= base_url('mahasiswa') ?>" class="nav-link <?= url_is('mahasiswa*') ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Data Mahasiswa
                </a>
                <a href="<?= base_url('alumni') ?>" class="nav-link <?= url_is('alumni*') ? 'active' : '' ?>">
                    <i class="bi bi-mortarboard-fill"></i> Data Alumni
                </a>
                <a href="<?= base_url('prestasi') ?>" class="nav-link <?= url_is('prestasi*') ? 'active' : '' ?>">
                    <i class="bi bi-trophy-fill"></i> Data Prestasi
                </a>
                <a href="<?= base_url('mbkm') ?>" class="nav-link <?= url_is('mbkm*') ? 'active' : '' ?>">
                    <i class="bi bi-journal-check"></i> Data MBKM
                </a>
                <?php endif; ?>

                <div class="nav-category">Sistem</div>
                <a href="#" class="nav-link">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
                
                <div class="mt-auto p-3">
                    <a href="<?= url_to('logout') ?>" class="nav-link text-danger border border-danger border-opacity-10 bg-danger bg-opacity-10">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content Wrapper -->
    <div id="content">
        <!-- Topbar -->
        <header class="topbar">
            <button class="btn btn-light d-lg-none me-3" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle border-0 rounded-3 d-flex align-items-center px-3 py-2" data-bs-toggle="dropdown">
                        <div class="bg-primary bg-opacity-10 rounded-circle text-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold mb-0 lh-1" style="font-size: 0.85rem;"><?= auth()->user()->name ?? auth()->user()->username ?></div>
                            <small class="text-muted" style="font-size: 0.7rem;"><?= strtoupper(auth()->user()->getGroups()[0] ?? 'User') ?></small>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-2 rounded-3">
                        <li><a class="dropdown-item rounded-2 py-2" href="#"><i class="bi bi-person me-2"></i> Profil</a></li>
                        <li><a class="dropdown-item rounded-2 py-2" href="#"><i class="bi bi-gear me-2"></i> Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-2 py-2 text-danger" href="<?= url_to('logout') ?>"><i class="bi bi-box-arrow-left me-2"></i> Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <?= $this->renderSection('breadcrumb') ?>
                </ol>
            </nav>

            <h2 class="fw-bold mb-4"><?= $this->renderSection('page_title') ?></h2>

            <?= $this->renderSection('content') ?>
        </main>

        <!-- Footer -->
        <footer>
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; SIMKVI <?= date('Y') ?></span>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Initialize DataTables
        $(document).ready(function() {
            $('.datatable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                "responsive": true
            });
        });

        // Sidebar Toggle for Mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Global SweetAlert Notifications
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        <?php if (session()->getFlashdata('message')) : ?>
            Toast.fire({
                icon: 'success',
                title: '<?= session()->getFlashdata('message') ?>'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#4f46e5'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')) : ?>
            <?php 
                $errors = session()->getFlashdata('errors');
                $errorMsg = is_array($errors) ? implode('\n', $errors) : $errors;
            ?>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: '<?= addslashes($errorMsg) ?>',
                confirmButtonColor: '#4f46e5'
            });
        <?php endif; ?>
    </script>
</body>
</html>
