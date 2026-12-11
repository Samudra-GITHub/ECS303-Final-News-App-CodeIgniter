<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a class="text-muted text-decoration-none small" href="<?= base_url('admin/articles') ?>">&larr; Back to articles</a>
    <h1 class="mt-1 mb-1 font-serif"><?= esc($adminTitle) ?></h1>
    <p class="text-muted small">Editorial Dispatches & Publication Desk</p>
</div>

<form method="post" action="<?= base_url('admin/article_form' . ($articleId ? '?id=' . $articleId : '')) ?>" enctype="multipart/form-data" id="article-form" class="card shadow-sm border-0" novalidate>
    <div class="card-body p-4 p-md-5">
        <?= csrf_field() ?>
        <?php if ($articleId): ?>
            <input type="hidden" name="id" value="<?= (int) $articleId ?>">
        <?php endif; ?>

        <div class="mb-4">
            <label class="form-label" for="title">Headline <span class="text-danger">*</span></label>
            <input class="form-control form-control-lg font-serif <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title"
                   maxlength="255" value="<?= esc($old['title']) ?>" placeholder="Enter authoritative editorial headline..." required>
            <?php if (isset($errors['title'])): ?>
                <div class="invalid-feedback d-block small"><?= esc($errors['title']) ?></div>
            <?php endif; ?>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label" for="category_id">Desk / Category <span class="text-danger">*</span></label>
                <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id" required>
                    <option value="">Select Desk...</option>
                    <?php foreach ($categoryRows as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (int) $old['category_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?>
                    <div class="invalid-feedback d-block small"><?= esc($errors['category_id']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="status">Publication Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft (Internal newsroom hold)</option>
                    <?php if (session()->get('admin_role') !== 'reporter'): ?>
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published (Live on Portal)</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label" for="summary">Standfirst / Deck Summary <span class="text-danger">*</span></label>
            <textarea class="form-control <?= isset($errors['summary']) ? 'is-invalid' : '' ?>" id="summary" name="summary"
                      rows="2" maxlength="500" placeholder="Brief summary displayed on front-page cards (10-500 chars)..." required><?= esc($old['summary']) ?></textarea>
            <?php if (isset($errors['summary'])): ?>
                <div class="invalid-feedback d-block small"><?= esc($errors['summary']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label class="form-label" for="body">Article Text <span class="text-danger">*</span> <span class="text-muted fw-normal lowercase">(separate paragraphs with an empty line)</span></label>
            <textarea class="form-control font-serif <?= isset($errors['body']) ? 'is-invalid' : '' ?>" id="body" name="body"
                      rows="12" placeholder="Full article body paragraphs..." required><?= esc($old['body']) ?></textarea>
            <?php if (isset($errors['body'])): ?>
                <div class="invalid-feedback d-block small"><?= esc($errors['body']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label class="form-label" for="image">Featured Illustration / Photograph</label>
            <?php if (!empty($article['image'])): ?>
                <div class="mb-2">
                    <img class="admin-thumb rounded border" src="<?= base_url(esc($article['image'])) ?>" alt="Current illustration">
                </div>
            <?php endif; ?>
            <input class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <?php if (isset($errors['image'])): ?>
                <div class="invalid-feedback d-block small"><?= esc($errors['image']) ?></div>
            <?php endif; ?>
            <div class="form-text text-muted small">Allowed formats: JPG, PNG, WebP (max 2 MB). If omitted, an editorial category illustration is automatically assigned.</div>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" id="is_breaking" name="is_breaking" value="1" <?= $old['is_breaking'] ? 'checked' : '' ?>>
            <label class="form-check-label fw-semibold" for="is_breaking">Flag as Breaking News (activates in the live ticker)</label>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-dark px-4 py-2" type="submit"><?= $articleId ? 'Save changes' : 'Create article' ?></button>
            <a class="btn btn-outline-secondary px-3 py-2" href="<?= base_url('admin/articles') ?>">Cancel</a>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
