<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Sertifikat IDUKA<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<li class="breadcrumb-item"><a href="<?= base_url('sertifikat-iduka') ?>">Sertifikat IDUKA</a></li>
<li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Sertifikat IDUKA<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Form Edit Sertifikat</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('sertifikat-iduka/update/' . $sertifikat->id) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="dosen_id" class="form-label">Dosen</label>
                        <select class="form-select select2" id="dosen_id" name="dosen_id" required>
                            <option value="">Pilih Dosen</option>
                            <?php foreach ($dosen as $d): ?>
                            <option value="<?= $d->id ?>" <?= (old('dosen_id') ?? $sertifikat->dosen_id) == $d->id ? 'selected' : '' ?>><?= esc($d->nama) ?> (<?= esc($d->nidn) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="lembaga" class="form-label">Lembaga</label>
                        <input type="text" class="form-control" id="lembaga" name="lembaga" value="<?= old('lembaga') ?? $sertifikat->lembaga ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="masa_berlaku" class="form-label">Masa Berlaku</label>
                        <input type="date" class="form-control" id="masa_berlaku" name="masa_berlaku" value="<?= old('masa_berlaku') ?? $sertifikat->masa_berlaku ?>">
                        <small class="text-muted">Kosongkan jika tidak ada masa berlaku.</small>
                    </div>

                    <div class="mb-3">
                        <label for="sertifikat" class="form-label">File Sertifikat (PDF/JPG/PNG, Max 2MB)</label>
                        <input type="file" class="form-control" id="sertifikat" name="sertifikat" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file. <?php if($sertifikat->sertifikat): ?><a href="<?= base_url('uploads/sertifikat/' . $sertifikat->sertifikat) ?>" target="_blank">Lihat file saat ini</a><?php endif; ?></small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('sertifikat-iduka') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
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
