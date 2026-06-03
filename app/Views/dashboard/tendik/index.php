<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Data Tendik<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Tendik</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Tenaga Kependidikan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tendik</h6>
            <small class="text-muted">Kelola data tenaga kependidikan perguruan tinggi.</small>
        </div>
        <?php if (auth()->user()->can('data.manage')): ?>
        <a href="<?= base_url('tendik/create') ?>" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Tendik
        </a>
        <?php endif; ?>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead class="bg-light text-muted small text-uppercase fw-bold">
                <tr>
                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                    <th class="py-3">Nama & NIP</th>
                    <th class="py-3">Pangkat/Gol</th>
                    <th class="py-3">Jabatan</th>
                    <th class="py-3">Pendidikan</th>
                    <th class="py-3">Kontak</th>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <th class="py-3 text-end pe-4">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="border-top-0">
                <?php $no = 1; foreach ($tendik as $t) : ?>
                <tr>
                    <td class="ps-4 py-3 fw-medium text-muted"><?= $no++ ?></td>
                    <td class="py-3">
                        <div class="fw-bold text-dark"><?= $t->name ?></div>
                        <div class="small text-muted"><?= $t->nip ?? '-' ?></div>
                    </td>
                    <td class="py-3">
                        <div class="small fw-medium text-dark"><?= $t->pangkat ?? '-' ?></div>
                        <div class="small text-muted"><?= $t->golongan ?? '-' ?></div>
                    </td>
                    <td class="py-3">
                        <div class="small fw-medium text-dark"><?= $t->jabatan_fungsional ?? '-' ?></div>
                        <div class="small text-muted"><?= $t->tugas ?? '-' ?></div>
                    </td>
                    <td class="py-3">
                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1">
                            <?= $t->pendidikan ?? '-' ?>
                        </span>
                    </td>
                    <td class="py-3">
                        <div class="small"><i class="bi bi-telephone me-1"></i> <?= $t->nomer_tlp ?? '-' ?></div>
                    </td>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <td class="py-3 text-end pe-4">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                <li><a class="dropdown-item rounded-2" href="<?= base_url('tendik/edit/' . $t->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('tendik/delete/' . $t->id) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data tendik ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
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
