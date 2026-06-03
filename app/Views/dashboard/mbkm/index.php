<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Data MBKM<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">MBKM</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen MBKM Mahasiswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kegiatan MBKM</h6>
            <small class="text-muted">Kelola data program Merdeka Belajar Kampus Merdeka.</small>
        </div>
        <?php if (auth()->user()->can('data.manage')): ?>
        <a href="<?= base_url('mbkm/create') ?>" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah MBKM
        </a>
        <?php endif; ?>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead class="bg-light text-muted small text-uppercase fw-bold">
                <tr>
                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                    <th class="py-3">Mahasiswa</th>
                    <th class="py-3">Jenis MBKM</th>
                    <th class="py-3">Tempat</th>
                    <th class="py-3">Durasi</th>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <th class="py-3 text-end pe-4">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="border-top-0">
                <?php $no = 1; foreach ($mbkm as $m) : ?>
                <tr>
                    <td class="ps-4 py-3 fw-medium text-muted"><?= $no++ ?></td>
                    <td class="py-3">
                        <div class="fw-bold text-dark"><?= $m->nama_mahasiswa ?></div>
                        <div class="small text-muted"><?= $m->npm ?></div>
                    </td>
                    <td class="py-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                            <?= $m->jenis_mbkm ?>
                        </span>
                    </td>
                    <td class="py-3">
                        <div class="small fw-medium text-dark"><?= $m->tempat ?></div>
                    </td>
                    <td class="py-3">
                        <div class="small fw-bold text-dark"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($m->start_date)) ?></div>
                        <div class="small text-muted"><i class="bi bi-arrow-right me-1"></i> <?= date('d M Y', strtotime($m->end_date)) ?></div>
                    </td>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <td class="py-3 text-end pe-4">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                <li><a class="dropdown-item rounded-2" href="<?= base_url('mbkm/edit/' . $m->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('mbkm/delete/' . $m->id) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data MBKM ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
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
