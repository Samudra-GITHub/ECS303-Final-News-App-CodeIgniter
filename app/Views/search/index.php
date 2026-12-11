<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">Search</p>
        <h1 class="page-title"><?= ($q !== '' && !$error) ? 'Results for “' . esc($q) . '”' : 'Search the news' ?></h1>
        <?php if (!$error): ?>
            <p class="meta"><?= $total ?> <?= $total === 1 ? 'article found' : 'articles found' ?></p>
        <?php endif; ?>
    </header>

    <!-- Search Hero Box -->
    <div class="search-hero-box mb-5">
        <form action="<?= base_url('search') ?>" method="get" class="d-flex flex-column flex-sm-row gap-2">
            <input class="form-control" type="search" name="q" value="<?= esc($q) ?>"
                   placeholder="Enter keyword, subject or author name..." aria-label="Search" maxlength="100">
            <button class="btn btn-dark text-nowrap" type="submit">Search Newsroom</button>
        </form>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-warning border py-3"><?= esc($error) ?></div>
    <?php elseif (empty($articles)): ?>
        <div class="text-center py-5">
            <p class="text-muted fs-5 mb-4">No stories matched your search query. Try broader keywords or browse by section:</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <?php foreach (all_categories() as $slug => $name): ?>
                    <a class="topic-pill" href="<?= esc(category_url($slug)) ?>"><?= esc($name) ?></a>
                <?php endforeach; ?>
            </div>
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
