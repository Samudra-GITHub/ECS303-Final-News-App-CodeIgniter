<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="mb-1 font-serif">Newsroom Categories</h1>
    <p class="text-muted small">Manage publication desks, section routing and taxonomy.</p>
</div>

<?php foreach ($errors as $er): ?>
    <div class="alert alert-danger py-2 small mb-3"><?= esc($er) ?></div>
<?php endforeach; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="post" action="<?= base_url('admin/categories' . ($editId ? '?edit=' . $editId : '')) ?>" class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h6 text-uppercase fw-bold letter-spacing-1 mb-3 text-secondary"><?= $editId ? 'Rename category' : 'Add category' ?></h2>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $editId ? 'edit' : 'add' ?>">
                <?php if ($editId): ?>
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label" for="name">Category Name</label>
                    <input class="form-control" id="name" name="name" maxlength="100" value="<?= esc($name) ?>" placeholder="e.g. Science & Culture" required>
                </div>
                
                <div class="d-flex gap-2">
                    <button class="btn btn-dark" type="submit"><?= $editId ? 'Save' : 'Add' ?></button>
                    <?php if ($editId): ?>
                        <a class="btn btn-outline-secondary" href="<?= base_url('admin/categories') ?>">Cancel</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
    
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Category Name</th>
                            <th class="d-none d-sm-table-cell">Slug</th>
                            <th class="text-end">Articles</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td class="fw-semibold text-dark"><?= esc($r['name']) ?></td>
                            <td class="text-muted d-none d-sm-table-cell font-monospace small"><?= esc($r['slug']) ?></td>
                            <td class="text-end fw-semibold"><?= (int) $r['articles'] ?></td>
                            <td class="text-end text-nowrap actions">
                                <a class="btn btn-sm btn-outline-dark" href="<?= base_url('admin/categories?edit=' . (int) $r['id']) ?>">Rename</a>
                                <form method="post" action="<?= base_url('admin/categories') ?>" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit" <?= $r['articles'] > 0 ? 'title="Has articles; will be refused"' : '' ?>>Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
