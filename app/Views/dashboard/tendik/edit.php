<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Tendik<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('tendik') ?>">Tendik</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Data Tendik<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Tendik</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('tendik/update/' . $tendik->id) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <!-- Data Pribadi -->
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold mb-3 text-muted">A. Data Pribadi</h6>
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= old('name', $tendik->name) ?>" placeholder="Masukkan nama lengkap" required>
                                <div class="invalid-feedback"><?= session('errors.name') ?></div>
                            </div>
                            <div class="mb-3">
                                <label for="nip" class="form-label fw-semibold">NIP / NIK</label>
                                <input type="text" class="form-control <?= session('errors.nip') ? 'is-invalid' : '' ?>" id="nip" name="nip" value="<?= old('nip', $tendik->nip) ?>" placeholder="Masukkan NIP atau NIK">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label fw-semibold">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= old('tempat_lahir', $tendik->tempat_lahir) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="tgl_lahir" class="form-label fw-semibold">Tgl Lahir</label>
                                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" value="<?= old('tgl_lahir', $tendik->tgl_lahir) ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="nomer_tlp" class="form-label fw-semibold">Nomer Telepon</label>
                                <input type="text" class="form-control" id="nomer_tlp" name="nomer_tlp" value="<?= old('nomer_tlp', $tendik->nomer_tlp) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="pendidikan" class="form-label fw-semibold">Pendidikan Terakhir</label>
                                <input type="text" class="form-control" id="pendidikan" name="pendidikan" value="<?= old('pendidikan', $tendik->pendidikan) ?>" placeholder="Contoh: S1 Teknik Informatika">
                            </div>
                        </div>

                        <!-- Data Kepegawaian -->
                        <div class="col-md-6 ps-4">
                            <h6 class="fw-bold mb-3 text-muted">B. Data Kepegawaian</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="pangkat" class="form-label fw-semibold">Pangkat</label>
                                    <input type="text" class="form-control" id="pangkat" name="pangkat" value="<?= old('pangkat', $tendik->pangkat) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="golongan" class="form-label fw-semibold">Golongan</label>
                                    <input type="text" class="form-control" id="golongan" name="golongan" value="<?= old('golongan', $tendik->golongan) ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="tmt" class="form-label fw-semibold">TMT CPNS/Pegawai</label>
                                <input type="date" class="form-control" id="tmt" name="tmt" value="<?= old('tmt', $tendik->tmt) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="jabatan_fungsional" class="form-label fw-semibold">Jabatan Fungsional</label>
                                <input type="text" class="form-control" id="jabatan_fungsional" name="jabatan_fungsional" value="<?= old('jabatan_fungsional', $tendik->jabatan_fungsional) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="tugas" class="form-label fw-semibold">Tugas Pokok</label>
                                <input type="text" class="form-control" id="tugas" name="tugas" value="<?= old('tugas', $tendik->tugas) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="tambahan" class="form-label fw-semibold">Tugas Tambahan</label>
                                <input type="text" class="form-control" id="tambahan" name="tambahan" value="<?= old('tambahan', $tendik->tambahan) ?>">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="tmt_vokasi" class="form-label fw-semibold">TMT Vokasi</label>
                                    <input type="date" class="form-control" id="tmt_vokasi" name="tmt_vokasi" value="<?= old('tmt_vokasi', $tendik->tmt_vokasi) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="tmt_pensiun" class="form-label fw-semibold">TMT Pensiun</label>
                                    <input type="date" class="form-control" id="tmt_pensiun" name="tmt_pensiun" value="<?= old('tmt_pensiun', $tendik->tmt_pensiun) ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= base_url('tendik') ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Perbarui Data Tendik</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
