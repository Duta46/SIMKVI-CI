<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Data Mahasiswa<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Data Mahasiswa Master<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="m-0 font-weight-bold text-primary">Daftar Mahasiswa</h6>
            <small class="text-muted">Manajemen data mahasiswa semua program studi.</small>
        </div>
        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
        <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Mahasiswa
        </a>
        <?php endif; ?>
    </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="bg-light text-muted small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">NPM</th>
                        <th class="py-3">Nama Mahasiswa</th>
                        <th class="py-3">Prodi</th>
                        <th class="py-3">Kontak</th>
                        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
                        <th class="py-3 text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach ($mahasiswa as $m) : ?>
                    <tr>
                        <td class="ps-4 py-3 fw-bold text-primary"><?= $m->npm ?></td>
                        <td class="py-3">
                            <div class="fw-bold text-dark"><?= $m->nama ?></div>
                            <small class="text-muted"><?= $m->alamat ? (strlen($m->alamat) > 30 ? substr($m->alamat, 0, 30) . '...' : $m->alamat) : '-' ?></small>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-indigo-600 bg-opacity-10 text-indigo-600 border border-indigo-600 border-opacity-10 px-2 py-1" style="color: #4f46e5; background-color: #f5f3ff;">
                                <?= $m->nama_prodi ?? '-' ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="small fw-medium text-dark"><?= $m->email ?? '-' ?></div>
                            <div class="small text-muted"><?= $m->telepon ?? '-' ?></div>
                        </td>
                        <?php if (auth()->user()->inGroup('superadmin', 'kaprodi')): ?>
                        <td class="py-3 text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                    <li><a class="dropdown-item rounded-2" href="<?= base_url('mahasiswa/edit/' . $m->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('mahasiswa/delete/' . $m->id) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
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
