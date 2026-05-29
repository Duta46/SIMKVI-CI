<?= $this->extend('auth/layout') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="card">
    <div class="card-header">
        <h3 class="fw-bold">Selamat Datang</h3>
        <p class="text-muted">Silakan masuk ke akun Anda</p>
    </div>
    <div class="card-body p-4">

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger" role="alert"><?= session('error') ?></div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= $error ?>
                        <br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= session('errors') ?>
                <?php endif ?>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
        <div class="alert alert-success" role="alert"><?= session('message') ?></div>
        <?php endif ?>

        <form action="<?= url_to('login') ?>" method="post">
            <?= csrf_field() ?>

            <!-- Email / Username -->
            <div class="mb-3">
                <label for="floatingEmailInput" class="form-label">Email atau Username</label>
                <input type="text" class="form-control" id="floatingEmailInput" name="email" inputmode="text" placeholder="Email atau username" value="<?= old('email') ?>" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="floatingPasswordInput" class="form-label">Password</label>
                <input type="password" class="form-control" id="floatingPasswordInput" name="password" inputmode="text" autocomplete="current-password" placeholder="Masukkan password" required>
            </div>

            <!-- Remember me -->
            <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" <?php if (old('remember')): ?> checked <?php endif ?>>
                    <label class="form-check-label" for="remember">
                        Ingat Saya
                    </label>
                </div>
            <?php endif; ?>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Masuk Sekarang</button>
            </div>

            <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
                <p class="text-center mt-3">
                    Lupa password? <a href="<?= url_to('magic-link') ?>">Kirim link masuk</a>
                </p>
            <?php endif ?>

            <?php if (setting('Auth.allowRegistration')) : ?>
                <p class="text-center mt-2">
                    Belum punya akun? <a href="<?= url_to('register') ?>">Daftar di sini</a>
                </p>
            <?php endif ?>

        </form>
    </div>
</div>
<?= $this->endSection() ?>
