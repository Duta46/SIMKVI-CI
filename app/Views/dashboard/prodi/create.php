<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Tambah Prodi<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('prodi') ?>" class="text-decoration-none text-muted">Prodi</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Tambah Program Studi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-10 col-xl-8">
        <div class="card border-0">
            <div class="card-body p-4 p-md-5">
                <form action="<?= base_url('prodi/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark small">Nama Program Studi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-building text-muted"></i></span>
                            <input type="text" name="nama_prodi" class="form-control bg-light border-start-0 ps-0" value="<?= old('nama_prodi') ?>" placeholder="Masukkan nama program studi" required>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="bi bi-check-lg me-2"></i> Simpan Prodi
                        </button>
                        <a href="<?= base_url('prodi') ?>" class="btn btn-light px-5 py-2 border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
