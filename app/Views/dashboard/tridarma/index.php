<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Daftar Tridarma<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<li class="breadcrumb-item active" aria-current="page">Tridarma</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Daftar Tridarma<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Data Tridarma</h6>
        <?php if (auth()->user()->can('data.manage')): ?>
        <a href="<?= base_url('tridarma/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tridarma
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Dosen</th>
                        <th>Perguruan Tinggi</th>
                        <th>Kegiatan MBKM</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Berakhir</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($tridarma as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($t->nama_dosen) ?></td>
                        <td><?= esc($t->perguruan_tinggi) ?></td>
                        <td><?= esc($t->kegiatan_mbkm) ?></td>
                        <td><?= date('d/m/Y', strtotime($t->waktu_mulai)) ?></td>
                        <td><?= date('d/m/Y', strtotime($t->waktu_berakhir)) ?></td>
                        <td>
                            <?php if (auth()->user()->can('data.manage')): ?>
                            <a href="<?= base_url('tridarma/edit/' . $t->id) ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="<?= base_url('tridarma/delete/' . $t->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
