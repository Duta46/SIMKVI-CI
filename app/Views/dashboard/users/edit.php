<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Edit Pengguna<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item"><a href="<?= base_url('users') ?>" class="text-decoration-none text-muted">Pengguna</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Edit Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-10 col-xl-8">
        <div class="card border-0">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h6 class="m-0 fw-bold text-dark">Perbarui Data Pengguna</h6>
                        <small class="text-muted">Ubah informasi akun dan peran pengguna di bawah ini.</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 p-md-5">
                <form action="<?= base_url('users/update/' . $user->id) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="section-title mb-4 pb-2 border-bottom border-light">
                        <h6 class="fw-bold text-primary small text-uppercase mb-0">Informasi Dasar</h6>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-at text-muted"></i></span>
                                <input type="text" name="username" class="form-control bg-light border-start-0 ps-0" value="<?= old('username', $user->username) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" value="<?= old('email', $user->email) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-text text-muted"></i></span>
                                <input type="text" name="name" class="form-control bg-light border-start-0 ps-0" value="<?= old('name', $user->name) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Nomor Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-phone text-muted"></i></span>
                                <input type="text" name="phone" class="form-control bg-light border-start-0 ps-0" value="<?= old('phone', $user->phone) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="section-title mb-4 pb-2 border-bottom border-light">
                        <h6 class="fw-bold text-primary small text-uppercase mb-0">Keamanan & Peran</h6>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="Kosongkan jika tidak diganti">
                            </div>
                            <small class="text-muted italic small mt-1 d-block">Minimal 8 karakter jika ingin mengganti.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Peran (Role) Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                                <select name="group" class="form-select bg-light border-start-0 ps-0" required>
                                    <?php $currentGroup = $user->getGroups()[0] ?? ''; ?>
                                    <option value="superadmin" <?= old('group', $currentGroup) == 'superadmin' ? 'selected' : '' ?>>Super Admin</option>
                                    <option value="pimpinan" <?= old('group', $currentGroup) == 'pimpinan' ? 'selected' : '' ?>>Pimpinan</option>
                                    <option value="kaprodi" <?= old('group', $currentGroup) == 'kaprodi' ? 'selected' : '' ?>>Kaprodi</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="bi bi-check-lg me-2"></i> Update Pengguna
                        </button>
                        <a href="<?= base_url('users') ?>" class="btn btn-light px-5 py-2 border">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
