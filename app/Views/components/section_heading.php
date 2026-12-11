<div class="section-head d-flex justify-content-between align-items-baseline">
    <h2><?= esc($name ?? category_name($slug)) ?></h2>
    <a class="more-link" href="<?= esc(category_url($slug)) ?>">More <?= esc($name ?? category_name($slug)) ?> &rarr;</a>
</div>

