<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Tambah Mahasiswa<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('mahasiswa') ?>" class="text-decoration-none text-muted">Mahasiswa</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Tambah Data Mahasiswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-10 col-xl-8">
        <div class="card border-0">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                        <i class="bi bi-person-plus-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="m-0 fw-bold text-dark">Formulir Data Mahasiswa</h6>
                        <small class="text-muted">Masukkan informasi mahasiswa secara lengkap.</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 p-md-5">
                <form action="<?= base_url('mahasiswa/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">NPM (Nomor Pokok Mahasiswa)</label>
                            <input type="text" name="npm" class="form-control bg-light border" value="<?= old('npm') ?>" placeholder="Masukkan NPM" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control bg-light border" value="<?= old('nama') ?>" placeholder="Masukkan nama mahasiswa" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Program Studi</label>
                            <select name="prodi_id" class="form-select bg-light border" required>
                                <option value="" selected disabled>Pilih Program Studi</option>
                                <?php foreach ($prodi as $p) : ?>
                                    <option value="<?= $p->id ?>" <?= old('prodi_id') == $p->id ? 'selected' : '' ?>><?= $p->nama_prodi ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Alamat Email</label>
                            <input type="email" name="email" class="form-control bg-light border" value="<?= old('email') ?>" placeholder="mahasiswa@kampus.ac.id">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control bg-light border" value="<?= old('telepon') ?>" placeholder="08...">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small">Alamat Tinggal</label>
                            <textarea name="alamat" class="form-control bg-light border" rows="3" placeholder="Masukkan alamat lengkap"><?= old('alamat') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="bi bi-check-lg me-2"></i> Simpan Data Mahasiswa
                        </button>
                        <a href="<?= base_url('mahasiswa') ?>" class="btn btn-light px-5 py-2 border">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
