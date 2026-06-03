<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Tridarma<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<li class="breadcrumb-item"><a href="<?= base_url('tridarma') ?>">Tridarma</a></li>
<li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Tridarma<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Form Edit Tridarma</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('tridarma/update/' . $tridarma->id) ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="dosen_id" class="form-label">Dosen</label>
                        <select class="form-select select2" id="dosen_id" name="dosen_id" required>
                            <option value="">Pilih Dosen</option>
                            <?php foreach ($dosen as $d): ?>
                            <option value="<?= $d->id ?>" <?= (old('dosen_id') ?? $tridarma->dosen_id) == $d->id ? 'selected' : '' ?>><?= esc($d->nama) ?> (<?= esc($d->nidn) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="perguruan_tinggi" class="form-label">Perguruan Tinggi</label>
                        <input type="text" class="form-control" id="perguruan_tinggi" name="perguruan_tinggi" value="<?= old('perguruan_tinggi') ?? $tridarma->perguruan_tinggi ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kegiatan_mbkm" class="form-label">Kegiatan MBKM</label>
                        <textarea class="form-control" id="kegiatan_mbkm" name="kegiatan_mbkm" rows="3" required><?= old('kegiatan_mbkm') ?? $tridarma->kegiatan_mbkm ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                            <input type="date" class="form-control" id="waktu_mulai" name="waktu_mulai" value="<?= old('waktu_mulai') ?? $tridarma->waktu_mulai ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_berakhir" class="form-label">Waktu Berakhir</label>
                            <input type="date" class="form-control" id="waktu_berakhir" name="waktu_berakhir" value="<?= old('waktu_berakhir') ?? $tridarma->waktu_berakhir ?>" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('tridarma') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    });
</script>
<?= $this->endSection() ?>
