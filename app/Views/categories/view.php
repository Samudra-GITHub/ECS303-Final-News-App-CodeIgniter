<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">Section</p>
        <h1 class="page-title"><?= esc($name) ?></h1>
        <p class="meta"><?= $total ?> <?= $total === 1 ? 'dispatched story' : 'dispatched stories' ?> in this desk</p>
    </header>

    <?php if (empty($articles)): ?>
        <div class="py-5 text-center">
            <p class="text-muted fs-5">No stories have been published in this section yet.</p>
            <a class="btn btn-dark mt-2" href="<?= base_url('/') ?>">Return to Front Page</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 g-lg-5">
            <?php foreach ($articles as $a): ?>
                <div class="col"><?= view('components/card_standard', ['a' => $a]) ?></div>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-5">
            <?= view('components/pagination', ['page' => $page, 'pages' => $pages, 'baseUrl' => $baseUrl]) ?>
        </div>
    <?php endif; ?>
</main>

<?= $this->endSection() ?>
