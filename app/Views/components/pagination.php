<?php if (($pages ?? 1) >= 2): ?>
<nav aria-label="Pages">
    <ul class="pagination news-pagination justify-content-center">
        <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" <?= ($page ?? 1) <= 1 ? 'href="#" tabindex="-1" aria-disabled="true"' : 'href="' . esc($baseUrl . 'page=' . (($page ?? 1) - 1)) . '"' ?>>&larr; Previous</a>
        </li>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i === ($page ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="<?= esc($baseUrl . 'page=' . $i) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= ($page ?? 1) >= $pages ? 'disabled' : '' ?>">
            <a class="page-link" <?= ($page ?? 1) >= $pages ? 'href="#" tabindex="-1" aria-disabled="true"' : 'href="' . esc($baseUrl . 'page=' . (($page ?? 1) + 1)) . '"' ?>>Next &rarr;</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

