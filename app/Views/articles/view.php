<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Reading Progress Indicator -->
<div id="reading-progress" class="reading-progress-bar"></div>

<main id="main" class="container py-4 py-lg-5">
    <div class="row g-4 g-lg-5">
        <article class="col-lg-8">
            
            <!-- Breadcrumbs -->
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="<?= base_url('/') ?>">Home</a>
                <span>/</span>
                <a href="<?= esc(category_url($article['category'])) ?>"><?= esc(category_name($article['category'])) ?></a>
            </nav>

            <!-- Headline & Deck -->
            <?= kicker($article) ?>
            <h1 class="article-title"><?= esc($article['title']) ?></h1>
            <p class="article-lead"><?= esc($article['excerpt']) ?></p>
            
            <!-- Byline & Meta -->
            <div class="article-meta">
                <span>By <strong><?= esc($article['author']) ?></strong></span>
                <span>·</span>
                <span><?= esc(date('j F Y, g:i a', strtotime($article['published_at']))) ?></span>
                <span>·</span>
                <span><?= esc(reading_time($article['body'])) ?></span>
                <span>·</span>
                <span><?= number_format($article['views']) ?> reads</span>
            </div>

            <!-- Featured Article Figure -->
            <figure class="article-figure">
                <div class="card-img-wrap ratio ratio-16x9">
                    <img src="<?= base_url(esc($article['image'])) ?>" alt="<?= esc($article['title']) ?>">
                </div>
            </figure>

            <!-- Prose Body with Classical Broadsheet Drop-Cap -->
            <div class="article-body">
                <?= render_body($article['body']) ?>
            </div>

            <div class="article-divider-mark">✦ ✦ ✦</div>

            <?= view('components/comments', ['article' => $article, 'comments' => $comments]) ?>

            <!-- More in this Category (Related) -->
            <?php if (!empty($related)): ?>
            <section class="category-section mt-5">
                <div class="section-head">
                    <h2>More in <?= esc(category_name($article['category'])) ?></h2>
                    <a class="more-link" href="<?= esc(category_url($article['category'])) ?>">View all &rarr;</a>
                </div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($related as $r): ?>
                        <div class="col">
                            <?= view('components/card_standard', ['a' => $r, 'showExcerpt' => false]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </article>

        <!-- Sidebar -->
        <aside class="col-lg-4" aria-label="Sidebar">
            <div class="sidebar-sticky">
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
