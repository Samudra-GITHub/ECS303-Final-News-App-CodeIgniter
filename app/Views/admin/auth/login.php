<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card login-card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="badge text-bg-dark text-uppercase letter-spacing-1 mb-2 px-2 py-1">Editorial Desk</span>
            <h1 class="h3 mb-1 font-serif">Admin Login</h1>
            <p class="text-muted small"><?= esc(SITE_NAME) ?> Newsroom Operations & Management</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small mb-3"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('admin/login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Administrator Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= esc($email ?? '') ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-dark w-100 py-2" type="submit">Log in to Dashboard</button>
        </form>
        <p class="text-center mt-4 mb-0 small"><a class="text-muted text-decoration-none" href="<?= base_url('/') ?>">&larr; Return to Public Front Page</a></p>
    </div>
</div>

<?= $this->endSection() ?>
