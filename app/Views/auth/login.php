<?= $this->extend('auth/layout') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="card">
    <div class="card-header pb-0">
        <div class="app-logo">
            <i class="fas fa-university"></i>
        </div>
        <h3 class="fw-bold">Selamat Datang</h3>
        <p class="text-muted">Silakan masuk ke akun Anda</p>
    </div>
    <div class="card-body p-4">

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= $error ?><br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= session('errors') ?>
                <?php endif ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= session('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif ?>

        <form action="<?= url_to('login') ?>" method="post">
            <?= csrf_field() ?>

            <!-- Email -->
            <div class="mb-3">
                <label for="floatingEmailInput" class="form-label fw-semibold">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control with-icon" id="floatingEmailInput" name="email" inputmode="email" placeholder="nama@contoh.com" value="<?= old('email') ?>" required autofocus>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="floatingPasswordInput" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control with-icon" id="floatingPasswordInput" name="password" inputmode="text" autocomplete="current-password" placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-radius: 0 12px 12px 0; border: 1px solid #e3e6f0; border-left: none;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Remember me -->
            <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" <?php if (old('remember')): ?> checked <?php endif ?>>
                    <label class="form-check-label text-muted" for="remember">
                        Ingat Saya di Perangkat Ini
                    </label>
                </div>
            <?php endif; ?>

            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk Sekarang
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function (e) {
        const password = document.getElementById('floatingPasswordInput');
        const icon = this.querySelector('i');
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>
<?= $this->endSection() ?>
