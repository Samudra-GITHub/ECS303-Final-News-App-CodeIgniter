<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">About us</p>
        <h1 class="page-title">About <?= esc(SITE_NAME) ?></h1>
        <p class="meta">The Journal of Record · Editorial Charter & Mission</p>
    </header>

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="static-body">
                <p class="lead text-muted fs-4"><strong><?= esc(SITE_NAME) ?></strong> is an independent digital news publication delivering rigorous, fact-based reporting on global affairs, science, technology, markets, and culture.</p>
                
                <h2 class="h4 mt-4 mb-3 font-serif">Editorial Standards & Ethics</h2>
                <p>Our newsroom operates on fundamental principles of accuracy, editorial independence, and thorough verification. Every dispatch is vetted by desk editors before publication, ensuring that sources are corroborated and context is transparently provided.</p>

                <h2 class="h4 mt-4 mb-3 font-serif">Our Coverage Desks</h2>
                <p>The Meridian organizes its continuous reporting across five core desks:</p>
                <ul>
                    <li><strong>World:</strong> Geopolitical developments, international treaties, diplomacy, and global environmental governance.</li>
                    <li><strong>Technology:</strong> Deep analysis of computing architecture, artificial intelligence, cybersecurity, and regulatory policy.</li>
                    <li><strong>Business:</strong> Financial markets, corporate governance, fiscal policy, and international trade dynamics.</li>
                    <li><strong>Education:</strong> Higher education research breakthroughs, institutional policy, and academic advancements.</li>
                    <li><strong>Sports:</strong> Comprehensive athletic competition analysis, tournament tracking, and investigative sports journalism.</li>
                </ul>

                <h2 class="h4 mt-4 mb-3 font-serif">Academic Background</h2>
                <p>This web application is developed as part of the ECS303 Web Technologies coursework, demonstrating a complete Model-View-Controller (MVC) architecture implemented with CodeIgniter 4, MariaDB, and modern responsive editorial web standards.</p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-box">
                <h3 class="sidebar-title">Masthead Leadership</h3>
                <ul class="list-unstyled mb-0">
                    <li class="py-2 border-bottom">
                        <strong>Editor-in-Chief</strong><br>
                        <span class="text-muted small">Site Admin (Editorial Board)</span>
                    </li>
                    <li class="py-2 border-bottom">
                        <strong>Managing Editor</strong><br>
                        <span class="text-muted small">Staff Reporter Desk</span>
                    </li>
                    <li class="py-2">
                        <strong>Academic Coursework</strong><br>
                        <span class="text-muted small">ECS303 Web Technologies</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection() ?>
