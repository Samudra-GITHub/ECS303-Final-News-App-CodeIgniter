<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">Contact</p>
        <h1 class="page-title">Contact the newsroom</h1>
        <p class="meta">Inquiries, Editorial Correspondence & Corrections</p>
    </header>

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="static-body">
                <p class="lead text-muted fs-5">We welcome comments, news tips, and inquiries from readers worldwide. Use the designated desk contacts below to reach the appropriate newsroom team.</p>

                <div class="newsroom-directory my-4">
                    <ul class="list-unstyled mb-0">
                        <li>
                            <strong>General Newsroom & Story Tips:</strong><br>
                            <span class="text-muted">newsroom@meridian.test</span>
                        </li>
                        <li>
                            <strong>Corrections & Fact-Checking Office:</strong><br>
                            <span class="text-muted">corrections@meridian.test</span>
                        </li>
                        <li>
                            <strong>Letters to the Editor:</strong><br>
                            <span class="text-muted">letters@meridian.test</span>
                        </li>
                        <li>
                            <strong>Syndication & Academic Rights:</strong><br>
                            <span class="text-muted">syndication@meridian.test</span>
                        </li>
                    </ul>
                </div>

                <p class="text-muted small"><em>Note: All email addresses above are configured as project placeholders for the ECS303 Web Technologies academic demonstration.</em></p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-box">
                <h3 class="sidebar-title">Newsroom Bureau</h3>
                <p class="small text-muted mb-2"><strong>The Meridian Editorial Headquarters</strong></p>
                <p class="small text-muted mb-3">Department of Computer Science & Web Technologies<br>ECS303 Campus Campus Hub</p>
                <p class="small text-muted mb-0"><strong>Operating Hours:</strong><br>Monday – Friday, 08:00 – 18:00 UTC</p>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection() ?>
