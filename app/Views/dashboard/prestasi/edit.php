<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Prestasi<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('prestasi') ?>">Prestasi</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Data Prestasi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Prestasi</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('prestasi/update/' . $prestasi->id) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_prestasi" class="form-label fw-semibold">Nama Prestasi</label>
                            <input type="text" class="form-control <?= session('errors.nama_prestasi') ? 'is-invalid' : '' ?>" id="nama_prestasi" name="nama_prestasi" value="<?= old('nama_prestasi', $prestasi->nama_prestasi) ?>" placeholder="Contoh: Juara 1 Lomba IT Nasional" required>
                            <div class="invalid-feedback">
                                <?= session('errors.nama_prestasi') ?>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dosen_id" class="form-label fw-semibold">Dosen Pembimbing</label>
                            <select class="form-select <?= session('errors.dosen_id') ? 'is-invalid' : '' ?>" id="dosen_id" name="dosen_id" required>
                                <option value="" disabled>Pilih Dosen</option>
                                <?php foreach ($dosen as $d): ?>
                                    <option value="<?= $d->id ?>" <?= old('dosen_id', $prestasi->dosen_id) == $d->id ? 'selected' : '' ?>><?= $d->nama ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                <?= session('errors.dosen_id') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tempat" class="form-label fw-semibold">Tempat Pelaksanaan</label>
                            <input type="text" class="form-control <?= session('errors.tempat') ? 'is-invalid' : '' ?>" id="tempat" name="tempat" value="<?= old('tempat', $prestasi->tempat) ?>" placeholder="Contoh: Jakarta" required>
                            <div class="invalid-feedback">
                                <?= session('errors.tempat') ?>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                            <input type="date" class="date-input form-control <?= session('errors.tanggal') ? 'is-invalid' : '' ?>" id="tanggal" name="tanggal" value="<?= old('tanggal', $prestasi->tanggal) ?>" required>
                            <div class="invalid-feedback">
                                <?= session('errors.tanggal') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="mahasiswa_ids" class="form-label fw-semibold d-block">Mahasiswa Peserta <small class="text-muted fw-normal">(Bisa pilih lebih dari satu)</small></label>
                        <select class="form-select select2-mahasiswa <?= session('errors.mahasiswa_ids') ? 'is-invalid' : '' ?>" id="mahasiswa_ids" name="mahasiswa_ids[]" multiple="multiple" data-placeholder="Cari dan pilih mahasiswa..." required>
                            <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m->id ?>" <?= (is_array(old('mahasiswa_ids')) && in_array($m->id, old('mahasiswa_ids'))) || (empty(old('mahasiswa_ids')) && in_array($m->id, $selectedIds)) ? 'selected' : '' ?>>
                                    <?= $m->npm ?> - <?= $m->nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.mahasiswa_ids')): ?>
                            <div class="text-danger small mt-1"><?= session('errors.mahasiswa_ids') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('prestasi') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2-mahasiswa').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $(this).data('placeholder'),
            closeOnSelect: false
        });
    });
</script>
<?= $this->endSection() ?>
