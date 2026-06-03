<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit PKM Masyarakat<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('pkm?tab=masyarakat') ?>">PKM</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit Masyarakat</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Data PKM Masyarakat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit PKM Masyarakat</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('pkm/masyarakat/update/' . $pkm->id) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="dosen_id" class="form-label fw-semibold">Dosen Pelaksana</label>
                        <select class="form-select select2-dosen <?= session('errors.dosen_id') ? 'is-invalid' : '' ?>" id="dosen_id" name="dosen_id" required>
                            <option value="" disabled>Cari Dosen...</option>
                            <?php foreach ($dosen as $d): ?>
                                <option value="<?= $d->id ?>" <?= old('dosen_id', $pkm->dosen_id) == $d->id ? 'selected' : '' ?>><?= $d->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= session('errors.dosen_id') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_jurnal" class="form-label fw-semibold">Nama Jurnal</label>
                        <input type="text" class="form-control <?= session('errors.nama_jurnal') ? 'is-invalid' : '' ?>" id="nama_jurnal" name="nama_jurnal" value="<?= old('nama_jurnal', $pkm->nama_jurnal) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="penelitian" class="form-label fw-semibold">Judul Penelitian</label>
                        <input type="text" class="form-control <?= session('errors.penelitian') ? 'is-invalid' : '' ?>" id="penelitian" name="penelitian" value="<?= old('penelitian', $pkm->penelitian) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mitra" class="form-label fw-semibold">Mitra</label>
                            <input type="text" class="form-control <?= session('errors.mitra') ? 'is-invalid' : '' ?>" id="mitra" name="mitra" value="<?= old('mitra', $pkm->mitra) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tempat" class="form-label fw-semibold">Tempat</label>
                            <input type="text" class="form-control <?= session('errors.tempat') ? 'is-invalid' : '' ?>" id="tempat" name="tempat" value="<?= old('tempat', $pkm->tempat) ?>" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('pkm?tab=masyarakat') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2-dosen').select2({ theme: 'bootstrap-5', width: '100%' });
    });
</script>
<?= $this->endSection() ?>
