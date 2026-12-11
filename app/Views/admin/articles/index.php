<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="mb-1">Newsroom Articles</h1>
        <p class="text-muted small mb-0">Welcome, <?= esc(session()->get('admin_name')) ?> · <?= $total ?> total · <?= $published ?> published · <?= $drafts ?> drafts</p>
    </div>
    <a class="btn btn-dark" href="<?= base_url('admin/article_form') ?>">+ New article</a>
</div>

<!-- Executive Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="admin-stats-card">
            <div class="stat-label">Total News Items</div>
            <div class="stat-value"><?= number_format($total) ?></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stats-card">
            <div class="stat-label">Published Dispatches</div>
            <div class="stat-value text-success"><?= number_format($published) ?></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stats-card">
            <div class="stat-label">Pending Drafts</div>
            <div class="stat-value text-secondary"><?= number_format($drafts) ?></div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th class="d-none d-md-table-cell">Category</th>
                    <th class="d-none d-lg-table-cell">Author</th>
                    <th>Status</th>
                    <th class="text-end d-none d-lg-table-cell">Views</th>
                    <th class="d-none d-md-table-cell">Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="table-title">
                        <span class="fw-semibold text-dark"><?= esc($r['title']) ?></span>
                        <?php if ($r['is_breaking']): ?>
                            <span class="badge text-bg-danger ms-1">Breaking</span>
                        <?php endif; ?>
                    </td>
                    <td class="d-none d-md-table-cell"><?= esc($r['category'] ?? '—') ?></td>
                    <td class="d-none d-lg-table-cell text-nowrap"><?= esc($r['author'] ?? '—') ?></td>
                    <td>
                        <span class="badge <?= $r['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                            <?= esc(ucfirst($r['status'])) ?>
                        </span>
                    </td>
                    <td class="text-end d-none d-lg-table-cell"><?= number_format($r['views']) ?></td>
                    <td class="text-nowrap d-none d-md-table-cell">
                        <?= esc(date('j M Y', strtotime($r['published_at'] ?? $r['created_at']))) ?>
                    </td>
                    <td class="text-end actions">
                        <a class="btn btn-sm btn-outline-dark" href="<?= base_url('article/' . esc(urlencode($r['slug']))) ?>" target="_blank" rel="noopener">View</a>
                        <a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/article_form?id=' . (int) $r['id']) ?>">Edit</a>
                        <?php if (session()->get('admin_role') !== 'reporter'): ?>
                        <form method="post" action="<?= base_url('admin/article_toggle') ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <input type="hidden" name="page" value="<?= $page ?>">
                            <button class="btn btn-sm btn-outline-secondary" type="submit"><?= $r['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
                        </form>
                        <?php endif; ?>
                        <form method="post" action="<?= base_url('admin/article_delete') ?>" class="d-inline"
                              onsubmit="return confirm('Delete this article permanently?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No articles in archive.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pages > 1): ?>
<nav class="mt-4" aria-label="Pages">
    <ul class="pagination news-pagination justify-content-center">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= base_url('admin/articles?page=' . $i) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?= $this->endSection() ?>
