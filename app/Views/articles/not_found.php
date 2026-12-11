<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-5 text-center">
    <h1 class="page-title">Article not found</h1>
    <p class="text-muted">The story you are looking for does not exist or has been removed.</p>
    <a class="btn btn-dark" href="<?= base_url('/') ?>">Back to homepage</a>
</main>

<?= $this->endSection() ?>

