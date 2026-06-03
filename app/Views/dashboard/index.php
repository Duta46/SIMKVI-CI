<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Ringkasan Eksekutif SIMKVI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Welcome Card -->
    <div class="col-12">
        <div class="card border-0 bg-primary text-white overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;">
            <div class="card-body p-4 p-md-5 position-relative">
                <div class="position-relative z-1">
                    <h2 class="fw-bold mb-2">Halo, <?= auth()->user()->name ?? auth()->user()->username ?>! 👋</h2>
                    <p class="lead mb-4 opacity-75">Sistem Informasi Manajemen Kinerja Vokasi & Industri siap membantu pemantauan akreditasi Anda.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url('dosen') ?>" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3 shadow-sm">
                            <i class="bi bi-person-workspace me-1"></i> Data Dosen
                        </a>
                        <a href="<?= base_url('pkm') ?>" class="btn btn-primary bg-white bg-opacity-20 border-white border-opacity-25 text-white fw-bold px-4 py-2 rounded-3 shadow-sm">
                            <i class="bi bi-journal-bookmark-fill me-1"></i> Data PKM
                        </a>
                    </div>
                </div>
                <i class="bi bi-award position-absolute end-0 bottom-0 opacity-10 mb-n4 me-n4" style="font-size: 15rem;"></i>
            </div>
        </div>
    </div>

    <!-- Principal Metrics Section -->
    <div class="col-12 mt-5">
        <h5 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Statistik Utama Institusi</h5>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm card-hover">
            <div class="card-body p-4 text-center">
                <div class="mx-auto bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-person-workspace fs-3"></i>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Dosen</h6>
                <h2 class="fw-bold mb-0"><?= number_format($count['dosen']) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm card-hover">
            <div class="card-body p-4 text-center">
                <div class="mx-auto bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h6 class="text-muted fw-medium mb-1">Mahasiswa Aktif</h6>
                <h2 class="fw-bold mb-0"><?= number_format($count['mahasiswa']) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm card-hover">
            <div class="card-body p-4 text-center">
                <div class="mx-auto bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-building fs-3"></i>
                </div>
                <h6 class="text-muted fw-medium mb-1">Program Studi</h6>
                <h2 class="fw-bold mb-0"><?= number_format($count['prodi']) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 h-100 shadow-sm card-hover">
            <div class="card-body p-4 text-center">
                <div class="mx-auto bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-mortarboard fs-3"></i>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Alumni</h6>
                <h2 class="fw-bold mb-0"><?= number_format($count['alumni']) ?></h2>
            </div>
        </div>
    </div>

    <!-- Accreditation Indicators -->
    <div class="col-12 mt-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-check-circle-fill me-2 text-success"></i>Indikator Akreditasi (Tridarma & Iduka)</h5>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Kegiatan Tridarma</h6>
                        <h3 class="fw-bold mb-0"><?= number_format($count['tridarma']) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-book-half fs-4"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0"><i class="bi bi-info-circle me-1"></i> Data kerja sama perguruan tinggi.</p>
            </div>
            <div class="bg-primary bg-opacity-10 py-2 px-4">
                <a href="<?= base_url('tridarma') ?>" class="text-primary small fw-bold text-decoration-none">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Sertifikat IDUKA</h6>
                        <h3 class="fw-bold mb-0"><?= number_format($count['iduka']) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-patch-check-fill fs-4"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0"><i class="bi bi-info-circle me-1"></i> Sertifikasi kompetensi industri.</p>
            </div>
            <div class="bg-warning bg-opacity-10 py-2 px-4">
                <a href="<?= base_url('sertifikat-iduka') ?>" class="text-warning small fw-bold text-decoration-none">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Total PKM</h6>
                        <h3 class="fw-bold mb-0"><?= number_format($count['pkm_masyarakat'] + $count['pkm_inter']) ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-2">
                    <div class="small">
                        <span class="text-muted">Masyarakat:</span> <strong><?= $count['pkm_masyarakat'] ?></strong>
                    </div>
                    <div class="small">
                        <span class="text-muted">Internasional:</span> <strong><?= $count['pkm_inter'] ?></strong>
                    </div>
                </div>
            </div>
            <div class="bg-danger bg-opacity-10 py-2 px-4">
                <a href="<?= base_url('pkm') ?>" class="text-danger small fw-bold text-decoration-none">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Student Performance & Activities -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-bottom border-light d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark">Distribusi Mahasiswa per Prodi</h6>
                <span class="badge bg-light text-dark border fw-normal">Total: <?= number_format($count['mahasiswa']) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">Program Studi</th>
                                <th class="text-center">Total Mahasiswa</th>
                                <th>Visualisasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($prodi_breakdown as $pb): ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?= $pb->nama_prodi ?></td>
                                <td class="text-center fw-bold"><?= $pb->total_mhs ?></td>
                                <td style="width: 250px;" class="pe-4">
                                    <?php 
                                        $percent = ($count['mahasiswa'] > 0) ? ($pb->total_mhs / $count['mahasiswa']) * 100 : 0;
                                    ?>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-primary rounded" role="progressbar" style="width: <?= $percent ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-indigo-900 text-white" style="background-color: #312e81;">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-trophy-fill text-warning fs-1 mb-2 d-block"></i>
                        <h4 class="fw-bold mb-1"><?= number_format($count['prestasi']) ?></h4>
                        <p class="mb-0 text-white-50 small">Prestasi Mahasiswa</p>
                        <hr class="my-3 opacity-25">
                        <a href="<?= base_url('prestasi') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">Lihat Prestasi</a>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-teal-600 text-white" style="background-color: #0d9488;">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-journal-check fs-1 mb-2 d-block text-white-50"></i>
                        <h4 class="fw-bold mb-1"><?= number_format($count['mbkm']) ?></h4>
                        <p class="mb-0 text-white-50 small">Mahasiswa Terlibat MBKM</p>
                        <hr class="my-3 opacity-25">
                        <a href="<?= base_url('mbkm') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">Detail MBKM</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .card-hover {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .progress {
        background-color: #f3f4f6;
    }
</style>
<?= $this->endSection() ?>
