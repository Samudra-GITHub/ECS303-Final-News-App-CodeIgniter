<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($adminTitle ?? 'Dashboard') ?> — <?= esc(SITE_NAME) ?> Admin</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<?php if (session()->get('admin_id')): ?>
<nav class="navbar navbar-expand-lg admin-bar sticky-top">
    <div class="container flex-wrap gap-2">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url('admin') ?>">
            <?= esc(SITE_NAME) ?> <small>Admin</small>
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 admin-nav ms-auto">
            <a class="admin-link" href="<?= base_url('admin/articles') ?>">Articles</a>
            <?php if (in_array(session()->get('admin_role'), ['editor', 'admin'], true)): ?>
                <a class="admin-link" href="<?= base_url('admin/categories') ?>">Categories</a>
                <a class="admin-link" href="<?= base_url('admin/comments') ?>">Comments</a>
            <?php endif; ?>
            <?php if (session()->get('admin_role') === 'admin'): ?>
                <a class="admin-link" href="<?= base_url('admin/users') ?>">Users</a>
            <?php endif; ?>
            <a class="admin-link text-white-50" href="<?= base_url('/') ?>" target="_blank" rel="noopener">View site &rarr;</a>
            <a class="btn btn-sm btn-light text-dark fw-semibold ms-2" href="<?= base_url('admin/article_form') ?>">+ New article</a>
            <form method="post" action="<?= base_url('admin/logout') ?>" class="m-0">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-light" type="submit">Log out</button>
            </form>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="container py-4 py-lg-5">
    <?php if ($msg = session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <?= esc($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($msg = session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <?= esc($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($msg = session()->getFlashdata('danger')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <?= esc($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>
