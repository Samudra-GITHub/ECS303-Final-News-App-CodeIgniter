<section id="comments" class="mt-5">
    <div class="section-head"><h2>Comments</h2></div>

    <?php if ($message = session()->getFlashdata('comment_message')): ?>
        <div class="alert alert-info"><?= esc($message) ?></div>
    <?php endif; ?>

    <?php foreach ($comments as $c): ?>
        <div class="comment">
            <p class="meta mb-1"><strong><?= esc($c['author'] ?? 'Reader') ?></strong> · <?= esc(date('j M Y', strtotime($c['created_at']))) ?></p>
            <p><?= nl2br(esc($c['comment'])) ?></p>
        </div>
    <?php endforeach; ?>
    <?php if (empty($comments)): ?>
        <p class="text-muted">No comments yet.</p>
    <?php endif; ?>

    <?php if (session()->get('user_id')): ?>
        <form method="post" action="<?= base_url('article/' . esc($article['slug'], 'url') . '/comments') ?>">
            <?= csrf_field() ?>
            <label class="form-label" for="comment">Your comment</label>
            <textarea class="form-control mb-2" id="comment" name="comment" rows="3" maxlength="1000" required></textarea>
            <button class="btn btn-dark" type="submit">Post comment</button>
        </form>
    <?php else: ?>
        <p><a href="<?= base_url('login') ?>">Log in</a> to comment.</p>
    <?php endif; ?>
</section>
