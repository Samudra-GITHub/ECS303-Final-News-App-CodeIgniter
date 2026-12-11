<article class="card-compact">
    <a class="card-img-wrap thumb" href="<?= esc(article_url($a)) ?>" tabindex="-1" aria-hidden="true">
        <img src="<?= base_url(esc($a['image'])) ?>" alt="<?= esc($a['title']) ?>" loading="lazy">
    </a>
    <div class="compact-body">
        <h4 class="compact-title">
            <a href="<?= esc(article_url($a)) ?>"><?= esc($a['title']) ?></a>
        </h4>
        <p class="meta mb-0"><?= esc(time_ago($a['published_at'])) ?></p>
    </div>
</article>
