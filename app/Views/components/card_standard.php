<article class="card-news">
    <a class="card-img-wrap ratio ratio-16x9 mb-3" href="<?= esc(article_url($a)) ?>" tabindex="-1" aria-hidden="true">
        <img src="<?= base_url(esc($a['image'])) ?>" alt="<?= esc($a['title']) ?>" loading="lazy">
    </a>
    <div class="card-body-inner">
        <?= kicker($a) ?>
        <h3 class="card-title-serif">
            <a href="<?= esc(article_url($a)) ?>"><?= esc($a['title']) ?></a>
        </h3>
        <?php if ($showExcerpt ?? true): ?>
            <p class="card-excerpt"><?= esc($a['excerpt']) ?></p>
        <?php endif; ?>
        <p class="meta">
            <?= esc($a['author']) ?> · <?= esc(time_ago($a['published_at'])) ?>
        </p>
    </div>
</article>
