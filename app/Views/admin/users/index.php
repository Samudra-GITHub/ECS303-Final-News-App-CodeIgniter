<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="mb-1">Users and roles</h1>
<p class="text-muted">A person signs up as a reader first. Then give them a staff role here.</p>
<div class="card shadow-sm border-0"><div class="table-responsive">
    <table class="table mb-0">
        <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= esc($r['name']) ?></td>
                <td><?= esc($r['email']) ?></td>
                <td>
                    <form method="post" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <select class="form-select form-select-sm w-auto" name="role" style="min-width: 9rem" aria-label="Role for <?= esc($r['name'], 'attr') ?>">
                            <?php foreach (['reader', 'reporter', 'editor', 'admin'] as $role): ?>
                                <option <?= $r['role'] === $role ? 'selected' : '' ?>><?= $role ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-outline-dark" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>
<?= $this->endSection() ?>
