<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Tambah MBKM<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('mbkm') ?>">MBKM</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Tambah Data MBKM<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form MBKM Baru</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('mbkm/store') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="mahasiswa_id" class="form-label fw-semibold">Pilih Mahasiswa</label>
                        <select class="form-select select2-mahasiswa <?= session('errors.mahasiswa_id') ? 'is-invalid' : '' ?>" id="mahasiswa_id" name="mahasiswa_id" required>
                            <option value="" selected disabled>Cari Mahasiswa...</option>
                            <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m->id ?>" <?= old('mahasiswa_id') == $m->id ? 'selected' : '' ?>>
                                    <?= $m->npm ?> - <?= $m->nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= session('errors.mahasiswa_id') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_mbkm" class="form-label fw-semibold">Jenis MBKM</label>
                        <select class="form-select <?= session('errors.jenis_mbkm') ? 'is-invalid' : '' ?>" id="jenis_mbkm" name="jenis_mbkm" required>
                            <option value="" selected disabled>Pilih Jenis</option>
                            <option value="Magang Merdeka" <?= old('jenis_mbkm') == 'Magang Merdeka' ? 'selected' : '' ?>>Magang Merdeka</option>
                            <option value="Studi Independen" <?= old('jenis_mbkm') == 'Studi Independen' ? 'selected' : '' ?>>Studi Independen</option>
                            <option value="Kampus Mengajar" <?= old('jenis_mbkm') == 'Kampus Mengajar' ? 'selected' : '' ?>>Kampus Mengajar</option>
                            <option value="Pertukaran Mahasiswa" <?= old('jenis_mbkm') == 'Pertukaran Mahasiswa' ? 'selected' : '' ?>>Pertukaran Mahasiswa</option>
                            <option value="KKN Tematik" <?= old('jenis_mbkm') == 'KKN Tematik' ? 'selected' : '' ?>>KKN Tematik</option>
                            <option value="Proyek Kemanusiaan" <?= old('jenis_mbkm') == 'Proyek Kemanusiaan' ? 'selected' : '' ?>>Proyek Kemanusiaan</option>
                            <option value="Riset/Penelitian" <?= old('jenis_mbkm') == 'Riset/Penelitian' ? 'selected' : '' ?>>Riset/Penelitian</option>
                            <option value="Wirausaha" <?= old('jenis_mbkm') == 'Wirausaha' ? 'selected' : '' ?>>Wirausaha</option>
                        </select>
                        <div class="invalid-feedback"><?= session('errors.jenis_mbkm') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="tempat" class="form-label fw-semibold">Tempat Pelaksanaan</label>
                        <input type="text" class="form-control <?= session('errors.tempat') ? 'is-invalid' : '' ?>" id="tempat" name="tempat" value="<?= old('tempat') ?>" placeholder="Contoh: PT. Teknologi Maju / Lokasi KKN" required>
                        <div class="invalid-feedback"><?= session('errors.tempat') ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" class="form-control <?= session('errors.start_date') ? 'is-invalid' : '' ?>" id="start_date" name="start_date" value="<?= old('start_date') ?>" required>
                            <div class="invalid-feedback"><?= session('errors.start_date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" class="form-control <?= session('errors.end_date') ? 'is-invalid' : '' ?>" id="end_date" name="end_date" value="<?= old('end_date') ?>" required>
                            <div class="invalid-feedback"><?= session('errors.end_date') ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('mbkm') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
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
            width: '100%'
        });
    });
</script>
<?= $this->endSection() ?>
