<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Manajemen Pengguna<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">Pengguna</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna</h6>
            <small class="text-muted">Kelola semua akses pengguna sistem di sini.</small>
        </div>
        <?php if (auth()->user()->can('users.create')): ?>
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary d-flex align-items-center shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Pengguna
        </a>
        <?php endif; ?>
    </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="bg-light text-muted small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">Pengguna</th>
                        <th class="py-3">Kontak</th>
                        <th class="py-3">Role</th>
                        <th class="py-3 text-center">Status</th>
                        <?php if (auth()->user()->can('users.edit', 'users.delete')): ?>
                        <th class="py-3 text-end pe-4">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach ($users as $user) : ?>
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle text-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?= $user->name ?></div>
                                    <div class="small text-muted">@<?= $user->username ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="small fw-medium text-dark"><?= $user->email ?></div>
                            <div class="small text-muted"><?= $user->phone ?? '<span class="text-light">-</span>' ?></div>
                        </td>
                        <td class="py-3">
                            <?php 
                                $groupName = $user->group ?? 'user';
                                $badgeClass = match($groupName) {
                                    'superadmin' => 'bg-danger',
                                    'pimpinan' => 'bg-warning text-dark',
                                    'kaprodi' => 'bg-primary',
                                    default => 'bg-secondary'
                                };
                            ?>
                            <span class="badge <?= $badgeClass ?> bg-opacity-10 text-opacity-100 border px-2 py-1" style="font-size: 0.75rem;">
                                <?= strtoupper($groupName) ?>
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <?php if ($user->active) : ?>
                                <span class="badge bg-success bg-opacity-10 text-success border-success border-opacity-25 px-2 py-1" style="font-size: 0.75rem;">Aktif</span>
                            <?php else : ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger border-danger border-opacity-25 px-2 py-1" style="font-size: 0.75rem;">Non-Aktif</span>
                            <?php endif ?>
                        </td>
                        <?php if (auth()->user()->can('users.edit', 'users.delete')): ?>
                        <td class="py-3 text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                    <?php if (auth()->user()->can('users.edit')): ?>
                                    <li><a class="dropdown-item rounded-2" href="<?= base_url('users/edit/' . $user->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                    <?php endif; ?>
                                    
                                    <?php if (auth()->user()->can('users.delete')): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('users/delete/' . $user->id) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
</div>
<?= $this->endSection() ?>
