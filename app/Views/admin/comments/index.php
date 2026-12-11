<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="mb-3">Comments</h1>
<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table mb-0">
        <thead class="table-light"><tr><th>Comment</th><th>Article</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= esc($r['comment']) ?><br><small class="text-muted"><?= esc($r['author'] ?? 'Reader') ?></small></td>
                <td><?= esc($r['title']) ?></td>
                <td><?= esc(ucfirst($r['status'])) ?></td>
                <td class="text-end text-nowrap">
                    <form method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn-sm btn-outline-success" name="action" value="approved">Approve</button>
                        <button class="btn btn-sm btn-outline-secondary" name="action" value="rejected">Reject</button>
                        <button class="btn btn-sm btn-outline-danger" name="action" value="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No comments.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<?= $this->endSection() ?>
