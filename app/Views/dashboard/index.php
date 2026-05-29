<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Welcome Card -->
    <div class="col-12">
        <div class="card border-0 bg-primary text-white overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;">
            <div class="card-body p-4 p-md-5 position-relative">
                <div class="position-relative z-1">
                    <h2 class="fw-bold mb-2">Halo, <?= auth()->user()->name ?? auth()->user()->username ?>! 👋</h2>
                    <p class="lead mb-4 opacity-75">Selamat datang kembali di sistem manajemen SIMKVI. Pantau data Anda dengan mudah hari ini.</p>
                    <a href="<?= base_url('users') ?>" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3 shadow-sm">
                        Kelola Pengguna
                    </a>
                </div>
                <!-- Abstract Background Icon -->
                <i class="bi bi-rocket-takeoff position-absolute end-0 bottom-0 opacity-10 mb-n4 me-n4" style="font-size: 15rem;"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">+12%</span>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Pengguna</h6>
                <h3 class="fw-bold mb-0">1,284</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-indigo-600 bg-opacity-10 text-indigo-600 rounded-3 p-2" style="color: #6366f1; background-color: #eef2ff;">
                        <i class="bi bi-file-earmark-text-fill fs-4"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">+5%</span>
                </div>
                <h6 class="text-muted fw-medium mb-1">Laporan Masuk</h6>
                <h3 class="fw-bold mb-0">85</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <span class="badge bg-light text-muted rounded-pill">Stable</span>
                </div>
                <h6 class="text-muted fw-medium mb-1">Status Sistem</h6>
                <h3 class="fw-bold mb-0 text-success">Aktif</h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2">
                        <i class="bi bi-activity fs-4"></i>
                    </div>
                </div>
                <h6 class="text-muted fw-medium mb-1">Sesi Aktif</h6>
                <h3 class="fw-bold mb-0">12</h3>
            </div>
        </div>
    </div>

    <!-- Profile Info Table -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <h6 class="m-0 fw-bold text-dark">Detail Akun Login</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light ps-4 py-3" width="200" style="font-size: 0.85rem; border-right: 1px solid #f3f4f6;">Username</th>
                                <td class="ps-4 py-3 fw-medium">@<?= auth()->user()->username ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4 py-3" style="font-size: 0.85rem; border-right: 1px solid #f3f4f6;">Email</th>
                                <td class="ps-4 py-3 fw-medium"><?= auth()->user()->email ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4 py-3" style="font-size: 0.85rem; border-right: 1px solid #f3f4f6;">Nama Lengkap</th>
                                <td class="ps-4 py-3 fw-medium text-primary fw-bold"><?= auth()->user()->name ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4 py-3" style="font-size: 0.85rem; border-right: 1px solid #f3f4f6;">Nomor Telepon</th>
                                <td class="ps-4 py-3 fw-medium"><?= auth()->user()->phone ?? '<span class="text-muted italic small">Belum diatur</span>' ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4 py-3" style="font-size: 0.85rem; border-right: 1px solid #f3f4f6;">Waktu Login</th>
                                <td class="ps-4 py-3">
                                    <span class="badge bg-light text-dark fw-normal border">
                                        <i class="bi bi-clock me-1"></i> <?= auth()->user()->last_active ? auth()->user()->last_active->toDateTimeString() : date('Y-m-d H:i:s') ?>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
