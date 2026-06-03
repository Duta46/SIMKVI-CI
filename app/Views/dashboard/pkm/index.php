<?= $this->extend('dashboard/layout') ?>

<?= $this->section('title') ?>Data PKM<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
    <li class="breadcrumb-item active" aria-current="page">PKM</li>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen PKM Dosen<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3" id="pkmTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-2 <?= $activeTab == 'masyarakat' ? 'active' : '' ?>" 
                    id="masyarakat-tab" data-bs-toggle="pill" data-bs-target="#masyarakat" type="button" role="tab">
                    <i class="bi bi-people-fill me-2"></i> PKM Masyarakat
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-2 <?= $activeTab == 'internasional' ? 'active' : '' ?>" 
                    id="internasional-tab" data-bs-toggle="pill" data-bs-target="#internasional" type="button" role="tab">
                    <i class="bi bi-globe me-2"></i> PKM Internasional
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="tab-content" id="pkmTabContent">
            <!-- PKM MASYARAKAT -->
            <div class="tab-pane fade <?= $activeTab == 'masyarakat' ? 'show active' : '' ?>" id="masyarakat" role="tabpanel">
                <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h6 class="m-0 fw-bold text-primary">Daftar PKM Masyarakat</h6>
                        <small class="text-muted">Data pengabdian masyarakat oleh dosen.</small>
                    </div>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <a href="<?= base_url('pkm/masyarakat/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle datatable w-100">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th>No</th>
                                <th>Dosen</th>
                                <th>Nama Jurnal</th>
                                <th>Penelitian</th>
                                <th>Mitra & Tempat</th>
                                <?php if (auth()->user()->can('data.manage')): ?>
                                <th class="text-end">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($masyarakat as $m) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold"><?= $m->nama_dosen ?></div>
                                </td>
                                <td><?= $m->nama_jurnal ?></td>
                                <td><?= $m->penelitian ?></td>
                                <td>
                                    <div class="small fw-bold"><?= $m->mitra ?></div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?= $m->tempat ?></div>
                                </td>
                                <?php if (auth()->user()->can('data.manage')): ?>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                            <li><a class="dropdown-item rounded-2" href="<?= base_url('pkm/masyarakat/edit/' . $m->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('pkm/masyarakat/delete/' . $m->id) ?>" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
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

            <!-- PKM INTERNASIONAL -->
            <div class="tab-pane fade <?= $activeTab == 'internasional' ? 'show active' : '' ?>" id="internasional" role="tabpanel">
                <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h6 class="m-0 fw-bold text-primary">Daftar PKM Internasional</h6>
                        <small class="text-muted">Data publikasi jurnal internasional oleh dosen.</small>
                    </div>
                    <?php if (auth()->user()->can('data.manage')): ?>
                    <a href="<?= base_url('pkm/internasional/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle datatable w-100">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th>No</th>
                                <th>Dosen</th>
                                <th>Judul</th>
                                <th>Jurnal</th>
                                <th>Identitas</th>
                                <?php if (auth()->user()->can('data.manage')): ?>
                                <th class="text-end">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($internasional as $i) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold"><?= $i->nama_dosen ?></div>
                                </td>
                                <td><?= $i->judul ?></td>
                                <td><?= $i->nama_jurnal ?></td>
                                <td>
                                    <div class="small">Vol: <?= $i->volume ?>, No: <?= $i->nomor ?></div>
                                    <span class="badge bg-secondary"><?= $i->tahun ?></span>
                                </td>
                                <?php if (auth()->user()->can('data.manage')): ?>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-3 border" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2">
                                            <li><a class="dropdown-item rounded-2" href="<?= base_url('pkm/internasional/edit/' . $i->id) ?>"><i class="bi bi-pencil me-2 text-primary"></i> Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item rounded-2 text-danger" href="<?= base_url('pkm/internasional/delete/' . $i->id) ?>" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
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
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Maintain tab in URL
        const tabs = document.querySelectorAll('#pkmTabs button');
        tabs.forEach(tab => {
            tab.addEventListener('shown.bs.tab', function (event) {
                const target = event.target.getAttribute('data-bs-target').replace('#', '');
                const url = new URL(window.location);
                url.searchParams.set('tab', target);
                window.history.pushState({}, '', url);
            });
        });
    });
</script>
<?= $this->endSection() ?>
