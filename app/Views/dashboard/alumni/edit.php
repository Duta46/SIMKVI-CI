<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Alumni<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('alumni') ?>">Alumni</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Data Alumni<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Alumni</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('alumni/update/' . $alumni->id) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= old('name', $alumni->name) ?>" placeholder="Masukkan nama lengkap" required>
                        <div class="invalid-feedback">
                            <?= session('errors.name') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tahun_lulus" class="form-label fw-semibold">Tahun Lulus</label>
                            <input type="number" class="form-control <?= session('errors.tahun_lulus') ? 'is-invalid' : '' ?>" id="tahun_lulus" name="tahun_lulus" value="<?= old('tahun_lulus', $alumni->tahun_lulus) ?>" placeholder="Contoh: 2023" required>
                            <div class="invalid-feedback">
                                <?= session('errors.tahun_lulus') ?>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status Saat Ini</label>
                            <select class="form-select <?= session('errors.status') ? 'is-invalid' : '' ?>" id="status" name="status" required>
                                <option value="" disabled>Pilih Status</option>
                                <option value="Bekerja" <?= old('status', $alumni->status) == 'Bekerja' ? 'selected' : '' ?>>Bekerja</option>
                                <option value="Wirausaha" <?= old('status', $alumni->status) == 'Wirausaha' ? 'selected' : '' ?>>Wirausaha</option>
                                <option value="Studi Lanjut" <?= old('status', $alumni->status) == 'Studi Lanjut' ? 'selected' : '' ?>>Studi Lanjut</option>
                                <option value="Mencari Kerja" <?= old('status', $alumni->status) == 'Mencari Kerja' ? 'selected' : '' ?>>Mencari Kerja</option>
                                <option value="Lainnya" <?= old('status', $alumni->status) == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                            <div class="invalid-feedback">
                                <?= session('errors.status') ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('alumni') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
