<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <div class="auth-card">
        <p class="kicker text-center mb-1">Join Our Readership</p>
        <h1 class="page-title text-center mb-2">Create account</h1>
        <p class="text-muted text-center small mb-4">Subscribe to independent journalism and reader discussions.</p>

        <form method="post" action="<?= base_url('signup') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= esc($values['name'] ?? '') ?>" maxlength="100" required>
                <?php if (isset($errors['name'])): ?>
                    <div class="invalid-feedback d-block small"><?= esc($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= esc($values['email'] ?? '') ?>" maxlength="150" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback d-block small"><?= esc($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" type="password" id="password" name="password" required>
                <div class="form-text text-muted small">At least 8 characters, containing both letters and numbers.</div>
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback d-block small"><?= esc($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="confirm_password">Confirm password</label>
                <input class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" type="password" id="confirm_password" name="confirm_password" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="invalid-feedback d-block small"><?= esc($errors['confirm_password']) ?></div>
                <?php endif; ?>
            </div>
            <button class="btn btn-dark w-100 py-2" type="submit">Complete Registration</button>
        </form>
        
        <div class="border-top mt-4 pt-3 text-center">
            <p class="mb-0 small text-muted">Already registered? <a class="fw-bold text-dark" href="<?= base_url('login') ?>">Sign in here</a></p>
        </div>
    </div>
</main>

<?= $this->endSection() ?>
