<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Breaking news ticker -->
<?php if (!empty($breaking)): ?>
<section class="ticker" aria-label="Breaking news">
    <div class="container d-flex align-items-center">
        <span class="ticker-label">Breaking</span>
        <div class="ticker-track">
            <div class="ticker-move">
                <?php foreach ($breaking as $b): ?>
                    <a class="ticker-item" href="<?= esc(article_url($b)) ?>"><?= esc($b['title']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<main id="main" class="container py-4 py-lg-5">

    <!-- Hero: Lead story + two supporting stories -->
    <?php if (!empty($featured)): ?>
    <section class="row g-4 g-lg-5 hero" aria-label="Top stories">
        <div class="col-lg-8">
            <article class="feature">
                <a class="card-img-wrap ratio ratio-16x9 mb-3 mb-md-4" href="<?= esc(article_url($featured)) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= base_url(esc($featured['image'])) ?>" alt="<?= esc($featured['title']) ?>">
                </a>
                <div class="feature-content">
                    <?= kicker($featured) ?>
                    <h1 class="feature-title">
                        <a href="<?= esc(article_url($featured)) ?>"><?= esc($featured['title']) ?></a>
                    </h1>
                    <p class="feature-excerpt"><?= esc($featured['excerpt']) ?></p>
                    <p class="meta">
                        By <strong><?= esc($featured['author']) ?></strong> · <?= esc(time_ago($featured['published_at'])) ?> · <span class="reading-time"><?= esc(reading_time($featured['excerpt'])) ?></span>
                    </p>
                </div>
            </article>
        </div>
        <div class="col-lg-4">
            <div class="supporting">
                <?php foreach ($supporting as $s): ?>
                    <div class="col-12">
                        <?= view('components/card_standard', ['a' => $s, 'showExcerpt' => true]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <div class="row g-4 g-lg-5 mt-1">

        <!-- Left column: Latest news and Category blocks -->
        <div class="col-lg-8">

            <!-- Latest News Grid -->
            <section aria-labelledby="latest-heading" class="mb-5">
                <div class="section-head">
                    <h2 id="latest-heading">Latest news</h2>
                    <span class="text-uppercase small fw-bold text-muted">Updated Continuously</span>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 g-4">
                    <?php foreach ($latest as $a): ?>
                        <div class="col"><?= view('components/card_standard', ['a' => $a]) ?></div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Category Section Blocks -->
            <?php foreach ($categorySections as $slug => $sec): ?>
            <section class="category-section" aria-label="<?= esc($sec['name']) ?>">
                <?= view('components/section_heading', ['slug' => $slug, 'name' => $sec['name']]) ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <?= view('components/card_standard', ['a' => $sec['lead']]) ?>
                    </div>
                    <div class="col-md-6 compact-list">
                        <?php foreach ($sec['items'] as $a): ?>
                            <?= view('components/card_compact', ['a' => $a]) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php endforeach; ?>

        </div>

        <!-- Right column: Trending and Topic Explorer Sidebar -->
        <aside class="col-lg-4" aria-label="Sidebar">
            <div class="sidebar-sticky">
                
                <!-- Trending Now Box -->
                <section class="sidebar-box">
                    <h2 class="sidebar-title">Trending now</h2>
                    <ol class="trending list-unstyled mb-0">
                        <?php foreach ($trending as $i => $t): ?>
                            <li>
                                <span class="trend-number"><?= $i + 1 ?></span>
                                <div>
                                    <a class="trend-title" href="<?= esc(article_url($t)) ?>"><?= esc($t['title']) ?></a>
                                    <p class="meta mb-0"><?= esc(category_name($t['category'])) ?> · <?= number_format($t['views']) ?> reads</p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>

                <!-- Browse By Topic Box -->
                <section class="sidebar-box">
                    <h2 class="sidebar-title">Browse by topic</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (all_categories() as $slug => $name): ?>
                            <a class="topic-pill" href="<?= esc(category_url($slug)) ?>"><?= esc($name) ?></a>
                        <?php endforeach; ?>
                    </div>
                </section>

            </div>
        </aside>
    </div>
</main>

<?= $this->endSection() ?>
