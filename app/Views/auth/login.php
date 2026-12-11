<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <div class="auth-card">
        <p class="kicker text-center mb-1">Reader Access</p>
        <h1 class="page-title text-center mb-2">Log in</h1>
        <p class="text-muted text-center small mb-4">Welcome back to <?= esc(SITE_NAME) ?>.</p>

        <?php if ($msg = session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small mb-3"><?= esc($msg) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small mb-3"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= esc($email ?? '') ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-dark w-100 py-2" type="submit">Sign in to The Meridian</button>
        </form>
        
        <div class="border-top mt-4 pt-3 text-center">
            <p class="mb-0 small text-muted">Don't have a reader account? <a class="fw-bold text-dark" href="<?= base_url('signup') ?>">Create an account</a></p>
        </div>
    </div>
</main>

<?= $this->endSection() ?>
