<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Data Dosen<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Dosen</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Data Dosen Master<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="m-0 font-weight-bold text-primary">Daftar Dosen</h6>
            <small class="text-muted">Manajemen data dosen perguruan tinggi.</small>
        </div>
        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
        <a href="<?= base_url('dosen/create') ?>" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Dosen
        </a>
        <?php endif; ?>
    </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="bg-light text-muted small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">NIDN</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">Email & Telepon</th>
                        <th class="py-3">Prodi</th>
                        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
                        <th class="py-3 text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach ($dosen as $d) : ?>
                    <tr>
                        <td class="ps-4 py-3 fw-bold text-primary"><?= $d->nidn ?></td>
                        <td class="py-3">
                            <div class="fw-bold text-dark"><?= $d->nama ?></div>
                        </td>
                        <td class="py-3">
                            <div class="small fw-medium text-dark"><?= $d->email ?? '-' ?></div>
                            <div class="small text-muted"><?= $d->telepon ?? '-' ?></div>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <?= $d->nama_prodi ?? '-' ?>
                            </span>
                        </td>
                        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
                        <td class="py-3 text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                    <li><a class="dropdown-item rounded-2" href="<?= base_url('dosen/edit/' . $d->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('dosen/delete/' . $d->id) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data dosen ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
                                </ul>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
</div>
<?= $this->endSection() ?>
