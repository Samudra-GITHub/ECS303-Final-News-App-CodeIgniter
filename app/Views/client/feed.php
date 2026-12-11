<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main id="main" class="container py-4 feed" data-api="<?= base_url('api/v1') ?>" data-base="<?= base_url('/') ?>">
    <div class="section-head"><h1 class="h2">Live feed</h1></div>

    <div class="feed-layout">
        <section>
            <div id="feed-tabs" class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="btn btn-sm btn-dark" data-category="">All</button>
            </div>
            <label class="visually-hidden" for="feed-search">Search</label>
            <input type="search" id="feed-search" class="form-control mb-3" placeholder="Search as you type">

            <p id="feed-status" class="text-muted" role="status"></p>
            <div id="feed-list" class="feed-grid"></div>
            <button type="button" id="feed-more" class="btn btn-outline-dark mt-3 d-none">Load more</button>
        </section>

        <aside class="sidebar-box">
            <h2 class="sidebar-title">Reader account</h2>
            <p id="api-message" class="small" role="status"></p>
            <form id="api-login" novalidate>
                <label class="form-label" for="api-email">Email</label>
                <input type="email" id="api-email" class="form-control mb-2" autocomplete="username">
                <label class="form-label" for="api-password">Password</label>
                <input type="password" id="api-password" class="form-control mb-2" autocomplete="current-password">
                <button class="btn btn-dark" type="submit">Log in to comment</button>
            </form>
            <button type="button" id="api-logout" class="btn btn-outline-dark d-none">Log out</button>
        </aside>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/client.js') ?>"></script>
<?= $this->endSection() ?>
