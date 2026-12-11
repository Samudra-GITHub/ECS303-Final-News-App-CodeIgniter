<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE) ?></title>
    <meta name="description" content="<?= esc(SITE_TAGLINE) ?>">

    <!-- Google Fonts: Editorial Serif & Contemporary Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,400;1,700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- The Meridian Editorial Stylesheet -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body id="top">

<a class="skip-link" href="#main">Skip to main content</a>

<!-- Top utility bar -->
<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="date-edition">
            <span><?= esc(date('l, j F Y')) ?></span>
            <span class="edition-badge">Global Edition</span>
        </div>
        <div class="topbar-links">
            <a href="<?= base_url('feed') ?>">Live feed</a>
            <a href="<?= base_url('about') ?>">About</a>
            <a href="<?= base_url('contact') ?>">Contact</a>
            <a href="<?= base_url('admin/login') ?>">Admin</a>
            <?php if (session()->get('user_id')): ?>
                <span class="topbar-user">Hi, <?= esc(session()->get('user_name')) ?></span>
                <form method="post" action="<?= base_url('logout') ?>" class="d-inline ms-1">
                    <?= csrf_field() ?>
                    <button class="topbar-btn" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= base_url('login') ?>">Log in</a>
                <a class="topbar-signup" href="<?= base_url('signup') ?>">Sign up</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Broadsheet Masthead -->
<header class="masthead">
    <div class="container">
        <div class="masthead-inner">
            <a class="logo" href="<?= base_url('/') ?>"><?= esc(SITE_NAME) ?></a>
            <p class="tagline d-none d-sm-block"><?= esc(SITE_TAGLINE) ?></p>
            <div class="masthead-meta-bar d-none d-md-flex">
                <span>The Journal of Record</span>
                <span>Established 2024 · Independent Newsroom</span>
                <span>Issue No. <?= date('W') ?></span>
            </div>
        </div>
    </div>
</header>

<!-- Main Navigation Bar -->
<nav class="navbar navbar-expand-lg main-nav sticky-top" aria-label="Main navigation">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <span class="d-lg-none nav-menu-label fw-bold text-uppercase small">Sections</span>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($activeCategory ?? '') === 'home' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
                </li>
                <?php foreach (all_categories() as $navSlug => $navName): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeCategory ?? '') === $navSlug ? 'active' : '' ?>"
                           href="<?= esc(category_url($navSlug)) ?>"><?= esc($navName) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form class="search-form d-flex" action="<?= base_url('search') ?>" method="get" role="search">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input class="form-control" type="search" name="q" value="<?= esc($searchTerm ?? '') ?>"
                       placeholder="Search news..." aria-label="Search news" maxlength="100">
                <button class="btn-search" type="submit" aria-label="Submit search">Search</button>
            </form>
        </div>
    </div>
</nav>

<!-- Main Content Area -->
<?= $this->renderSection('content') ?>

<!-- Broadsheet Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <div class="footer-logo"><?= esc(SITE_NAME) ?></div>
                <p class="footer-text"><?= esc(SITE_TAGLINE) ?>. Rigorous, independent journalism delivering context, truth, and depth across global developments.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h5>Sections</h5>
                <ul class="list-unstyled">
                    <?php foreach (all_categories() as $navSlug => $navName): ?>
                        <li><a href="<?= esc(category_url($navSlug)) ?>"><?= esc($navName) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Newsroom</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= base_url('about') ?>">About us</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                    <li><a href="<?= base_url('about') ?>">Editorial standards</a></li>
                    <li><a href="<?= base_url('contact') ?>">Corrections policy</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Account</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= base_url('login') ?>">Reader login</a></li>
                    <li><a href="<?= base_url('signup') ?>">Reader register</a></li>
                    <li><a href="<?= base_url('admin/login') ?>">Admin login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= esc(SITE_NAME) ?>. Academic Coursework project for ECS303 Web Technologies.</span>
            <a href="#top">Back to top &uarr;</a>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
