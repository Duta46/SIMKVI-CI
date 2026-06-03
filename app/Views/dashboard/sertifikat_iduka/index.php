<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Daftar Sertifikat IDUKA<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<li class="breadcrumb-item active" aria-current="page">Sertifikat IDUKA</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Daftar Sertifikat IDUKA<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Data Sertifikat</h6>
        <?php if (auth()->user()->can('data.manage')): ?>
        <a href="<?= base_url('sertifikat-iduka/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Sertifikat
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
                        <th>Lembaga</th>
                        <th>Masa Berlaku</th>
                        <th>Sertifikat</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($sertifikat as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($s->nama_dosen) ?></td>
                        <td><?= esc($s->lembaga) ?></td>
                        <td><?= $s->masa_berlaku ? date('d/m/Y', strtotime($s->masa_berlaku)) : '-' ?></td>
                        <td>
                            <?php if ($s->sertifikat): ?>
                            <a href="<?= base_url('uploads/sertifikat/' . $s->sertifikat) ?>" target="_blank" class="btn btn-info btn-sm">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat
                            </a>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (auth()->user()->can('data.manage')): ?>
                            <a href="<?= base_url('sertifikat-iduka/edit/' . $s->id) ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="<?= base_url('sertifikat-iduka/delete/' . $s->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
